// assets/js/cashbook.js

document.addEventListener('DOMContentLoaded', function() {
    
    // Initial fetch
    fetchCashBookData();

    // Month filter change
    document.getElementById('monthFilter').addEventListener('change', function() {
        fetchCashBookData(this.value);
    });

    // Form submission (Save / Add)
    document.getElementById('cashBookForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let txId = document.getElementById('tx_id').value;
        
        let url = BASE_URL + (txId ? '/cash_book/update' : '/cash_book/store');
        
        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                clearForm();
                fetchCashBookData(document.getElementById('monthFilter').value);
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Update button click (if not submitting form)
    document.getElementById('btn-update').addEventListener('click', function() {
        document.getElementById('btn-save').click();
    });

    // Clear form
    document.getElementById('btn-clear').addEventListener('click', clearForm);

    // Delete button click
    document.getElementById('btn-delete').addEventListener('click', function() {
        if(!confirm("Are you sure you want to delete this transaction?")) return;
        
        let txId = document.getElementById('tx_id').value;
        let formData = new FormData();
        formData.append('id', txId);
        
        fetch(BASE_URL + '/cash_book/delete', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                clearForm();
                fetchCashBookData(document.getElementById('monthFilter').value);
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});

function fetchCashBookData(month = null) {
    if(!month) month = document.getElementById('monthFilter').value;
    
    fetch(`${BASE_URL}/cash_book/fetch?month=${month}`)
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                renderTable(data);
                updateTotalPanel(data);
            }
        })
        .catch(error => console.error('Error fetching data:', error));
}

function renderTable(data) {
    let tbody = document.getElementById('cashBookTbody');
    let tfoot = document.getElementById('cashBookTfoot');
    
    tbody.innerHTML = '';
    
    // Opening Balance Row
    let trOpen = document.createElement('tr');
    trOpen.className = 'bg-light';
    trOpen.innerHTML = `
        <td colspan="3" class="text-end fw-bold">Opening Balance:</td>
        <td></td>
        <td></td>
        <td class="fw-bold">${formatCurrency(data.opening_balance)}</td>
        <td></td>
    `;
    tbody.appendChild(trOpen);
    
    // Transactions
    if(data.transactions && data.transactions.length > 0) {
        data.transactions.forEach(tx => {
            let tr = document.createElement('tr');
            tr.style.cursor = 'pointer';
            
            // Allow row clicking to populate form for editing
            tr.addEventListener('click', () => populateForm(tx));
            
            let debitStr = parseFloat(tx.debit) > 0 ? formatCurrency(tx.debit) : '-';
            let creditStr = parseFloat(tx.credit) > 0 ? formatCurrency(tx.credit) : '-';
            
            // Format date nicely
            let dObj = new Date(tx.transaction_date);
            let dateStr = dObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).replace(/ /g, '-');
            
            tr.innerHTML = `
                <td>${dateStr}</td>
                <td>${escapeHtml(tx.description)}</td>
                <td>${escapeHtml(tx.reference_page || '')}</td>
                <td class="text-success">${debitStr}</td>
                <td class="text-danger">${creditStr}</td>
                <td class="fw-bold text-primary">${formatCurrency(tx.dynamic_balance)}</td>
                <td><small>${escapeHtml(tx.remarks || '')}</small></td>
            `;
            tbody.appendChild(tr);
        });
    } else {
        let trEmpty = document.createElement('tr');
        trEmpty.innerHTML = `<td colspan="7" class="text-center text-muted py-4">No transactions recorded for this month.</td>`;
        tbody.appendChild(trEmpty);
    }
    
    // Footer
    tfoot.innerHTML = `
        <tr class="bg-light">
            <td colspan="3" class="text-end fw-bold">Monthly Totals:</td>
            <td class="fw-bold text-success">${formatCurrency(data.total_debit)}</td>
            <td class="fw-bold text-danger">${formatCurrency(data.total_credit)}</td>
            <td class="fw-bold text-primary">${formatCurrency(data.closing_balance)}</td>
            <td></td>
        </tr>
    `;
}

function updateTotalPanel(data) {
    document.getElementById('liveTotalBalance').textContent = formatCurrency(data.closing_balance);
    document.getElementById('liveTotalDebit').textContent = formatCurrency(data.total_debit);
    document.getElementById('liveTotalCredit').textContent = formatCurrency(data.total_credit);
}

function populateForm(tx) {
    document.getElementById('tx_id').value = tx.id;
    document.getElementById('transaction_date').value = tx.transaction_date;
    document.getElementById('description').value = tx.description;
    document.getElementById('reference_page').value = tx.reference_page;
    document.getElementById('debit').value = parseFloat(tx.debit) || '';
    document.getElementById('credit').value = parseFloat(tx.credit) || '';
    document.getElementById('remarks').value = tx.remarks;
    
    // Switch buttons to edit mode
    document.getElementById('btn-save').classList.add('d-none');
    document.getElementById('btn-update').classList.remove('d-none');
    document.getElementById('btn-delete').classList.remove('d-none');
}

function clearForm() {
    document.getElementById('tx_id').value = '';
    document.getElementById('cashBookForm').reset();
    document.getElementById('transaction_date').value = new Date().toISOString().split('T')[0];
    
    // Switch buttons back to add mode
    document.getElementById('btn-save').classList.remove('d-none');
    document.getElementById('btn-update').classList.add('d-none');
    document.getElementById('btn-delete').classList.add('d-none');
}

function formatCurrency(num) {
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
