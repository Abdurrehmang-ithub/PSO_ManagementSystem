// assets/js/supply_orders.js

document.addEventListener('DOMContentLoaded', function() {
    
    $('.select2').select2({ theme: 'bootstrap-5' });

    fetchOrders();

    document.getElementById('monthFilter').addEventListener('change', fetchOrders);

    // Auto calculate Total Cost
    function calculateTotal() {
        let liters = parseFloat(document.getElementById('order_liters').value) || 0;
        let rate = parseFloat(document.getElementById('fuel_rate').value) || 0;
        document.getElementById('total_cost').value = (liters * rate).toFixed(2);
    }
    document.getElementById('order_liters').addEventListener('input', calculateTotal);
    document.getElementById('fuel_rate').addEventListener('input', calculateTotal);

    // Form submission (Save / Update)
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let id = document.getElementById('order_id').value;
        let url = BASE_URL + (id ? '/supply_orders/update' : '/supply_orders/store');
        
        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                clearForm();
                fetchOrders();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Delete Order
    document.getElementById('btn-delete').addEventListener('click', function() {
        let id = document.getElementById('order_id').value;
        if(!id) return;
        
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                let formData = new FormData();
                formData.append('id', id);
                
                fetch(BASE_URL + '/supply_orders/delete', {
                    method: 'POST',
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    if(data.status === 'success') {
                        Swal.fire('Deleted!', 'Order has been deleted.', 'success');
                        clearForm();
                        fetchOrders();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
            }
        });
    });

    document.getElementById('btn-update').addEventListener('click', function() {
        document.getElementById('btn-save').click();
    });

    document.getElementById('btn-clear').addEventListener('click', clearForm);

    // Payment Form Toggle Bank
    document.getElementById('pay_method').addEventListener('change', function() {
        let bankDiv = document.getElementById('bank_selection_div');
        let bankSelect = document.getElementById('pay_bank_id');
        if(this.value === 'Bank') {
            bankDiv.classList.remove('d-none');
            bankSelect.required = true;
        } else {
            bankDiv.classList.add('d-none');
            bankSelect.required = false;
        }
    });

    // Payment Form Submit
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Prevent accidental double clicks
        let btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        
        let formData = new FormData(this);
        
        fetch(BASE_URL + '/supply_orders/add_payment', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = 'Submit Payment';
            
            if(data.status === 'success') {
                Swal.fire('Success!', data.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();
                fetchOrders();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.disabled = false;
            btn.innerHTML = 'Submit Payment';
        });
    });
});

function fetchOrders() {
    let month = document.getElementById('monthFilter').value;
    
    fetch(`${BASE_URL}/supply_orders/fetch?month=${month}`)
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                updateSummary(data.summary);
                renderTable(data.orders);
            }
        })
        .catch(error => console.error('Error fetching data:', error));
}

function updateSummary(s) {
    document.getElementById('sumOrders').textContent = s.total_orders;
    document.getElementById('sumLiters').textContent = formatNum(s.total_liters);
    document.getElementById('sumCost').textContent = 'Rs ' + formatNum(s.total_cost);
    document.getElementById('sumPaid').textContent = 'Rs ' + formatNum(s.total_paid);
    document.getElementById('sumOutstanding').textContent = 'Rs ' + formatNum(s.outstanding_balance);
    
    document.getElementById('sumOverdue').textContent = s.overdue_orders;
    document.getElementById('sumPending').textContent = s.pending_orders;
}

function renderTable(orders) {
    let tbody = document.getElementById('ordersTbody');
    tbody.innerHTML = '';
    
    if(orders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="13" class="text-center py-4 text-muted">No orders found for this month.</td></tr>';
        return;
    }
    
    orders.forEach(o => {
        let tr = document.createElement('tr');
        
        let dObj = new Date(o.order_date);
        let dateStr = dObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).replace(/ /g, '-');
        
        let dueObj = new Date(o.due_date);
        let dueStr = dueObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).replace(/ /g, '-');
        
        // Payment Status Badge
        let payBadge = '';
        if(o.payment_status === 'Paid') payBadge = '<span class="badge bg-success">Paid</span>';
        else if(o.payment_status === 'Partially Paid') payBadge = '<span class="badge bg-warning text-dark">Partially Paid</span>';
        else payBadge = '<span class="badge bg-danger">Unpaid</span>';
        
        // Due Alert Status
        let days = parseInt(o.days_remaining);
        let alertBadge = '';
        let remText = '';
        if(o.payment_status === 'Paid') {
            alertBadge = '<span class="badge bg-success"><i class="fas fa-check"></i> Clear</span>';
        } else {
            if(days > 5) {
                alertBadge = `<span class="badge bg-success">Safe (${days} days)</span>`;
            } else if(days > 0 && days <= 5) {
                alertBadge = `<span class="badge bg-warning text-dark">Close (${days} days)</span>`;
            } else if(days === 0) {
                alertBadge = `<span class="badge text-white" style="background-color: #fd7e14;">Due Today</span>`;
            } else {
                alertBadge = `<span class="badge bg-danger text-white">Overdue (${Math.abs(days)} days)</span>`;
            }
        }
        
        tr.innerHTML = `
            <td class="fw-bold">${o.order_number}</td>
            <td>${dateStr}</td>
            <td><small>${escapeHtml(o.vendor_name)}</small></td>
            <td>${escapeHtml(o.product_name)}</td>
            <td>${formatNum(o.order_liters)}</td>
            <td class="text-danger fw-bold">${formatNum(o.total_cost)}</td>
            <td class="text-success">${formatNum(o.paid_amount)}</td>
            <td class="text-danger fw-bold">${formatNum(o.remaining_amount)}</td>
            <td>${payBadge}</td>
            <td>${dueStr}</td>
            <td>${alertBadge}</td>
            <td><small>${escapeHtml(o.target_party)} <br> ${escapeHtml(o.invoice_number)}</small></td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary rounded-0 py-0 px-2 btn-edit" title="Edit Order"><i class="fas fa-pencil-alt"></i></button>
                <button class="btn btn-sm btn-success rounded-0 py-0 px-2 btn-pay" title="Add Payment" ${o.payment_status === 'Paid' ? 'disabled' : ''}><i class="fas fa-dollar-sign"></i> Pay</button>
            </td>
        `;
        
        tr.querySelector('.btn-edit').addEventListener('click', () => populateForm(o));
        tr.querySelector('.btn-pay').addEventListener('click', () => openPaymentModal(o));
        
        tbody.appendChild(tr);
    });
}

function populateForm(o) {
    document.getElementById('order_id').value = o.id;
    document.getElementById('order_number').value = o.order_number;
    document.getElementById('order_date').value = o.order_date;
    $('#vendor_id').val(o.vendor_id).trigger('change');
    document.getElementById('product_id').value = o.product_id;
    document.getElementById('order_liters').value = o.order_liters;
    document.getElementById('fuel_rate').value = o.fuel_rate;
    document.getElementById('total_cost').value = o.total_cost;
    document.getElementById('target_party').value = o.target_party;
    document.getElementById('due_date').value = o.due_date;
    document.getElementById('invoice_number').value = o.invoice_number;
    document.getElementById('vehicle_number').value = o.vehicle_number;
    document.getElementById('driver_name').value = o.driver_name;
    document.getElementById('remarks').value = o.remarks;
    
    document.getElementById('btn-save').classList.add('d-none');
    document.getElementById('btn-update').classList.remove('d-none');
    document.getElementById('btn-delete').classList.remove('d-none');
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openPaymentModal(o) {
    document.getElementById('paymentForm').reset();
    document.getElementById('pay_order_id').value = o.id;
    document.getElementById('pay_order_num_lbl').textContent = o.order_number;
    document.getElementById('pay_outstanding_lbl').value = 'Rs ' + formatNum(o.remaining_amount);
    document.getElementById('pay_amount').value = parseFloat(o.remaining_amount).toFixed(2);
    
    // Reset bank selection UI
    document.getElementById('pay_method').value = 'Cash';
    document.getElementById('bank_selection_div').classList.add('d-none');
    document.getElementById('pay_bank_id').required = false;
    
    var myModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    myModal.show();
}

function clearForm() {
    document.getElementById('order_id').value = '';
    // Regenerate order num logic simplified: just reload page to get next number from server, 
    // or we just leave it for now. Actually reloading is safest.
    location.reload();
}

function formatNum(num) {
    return parseFloat(num).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

function escapeHtml(unsafe) {
    return (unsafe || '').toString()
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/"/g, "&quot;")
         .replace(/'/g, "&#039;");
}
