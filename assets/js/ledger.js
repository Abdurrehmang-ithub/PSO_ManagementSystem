// assets/js/ledger.js

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize Select2
    $('#accountSelect').select2({
        theme: 'bootstrap-5', // Just standard styling is fine since we tweaked CSS
        placeholder: '-- Search and Select Account --',
        allowClear: true
    });

    // Handle account selection
    $('#accountSelect').on('change', function() {
        let accountId = $(this).val();
        if(accountId) {
            document.getElementById('form_account_id').value = accountId;
            document.getElementById('transactionFormContainer').classList.remove('d-none');
            document.getElementById('accountDetails').classList.remove('d-none');
            fetchLedgerData(accountId);
        } else {
            document.getElementById('form_account_id').value = '';
            document.getElementById('transactionFormContainer').classList.add('d-none');
            document.getElementById('accountDetails').classList.add('d-none');
            
            // Reset table and balance
            document.getElementById('ledgerTbody').innerHTML = `<tr><td colspan="8" class="text-center text-muted py-4">Please select an account to view ledger.</td></tr>`;
            document.getElementById('ledgerTfoot').innerHTML = '';
            document.getElementById('liveCurrentBalance').textContent = '-';
            document.getElementById('liveCurrentBalance').className = 'fw-bold text-secondary';
        }
    });

    // Form submission (Save / Add)
    document.getElementById('ledgerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let txId = document.getElementById('tx_id').value;
        let accountId = document.getElementById('form_account_id').value;
        
        let url = BASE_URL + (txId ? '/account_ledger/update' : '/account_ledger/store');
        
        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                clearForm();
                fetchLedgerData(accountId);
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Add Account Form Submission
    document.getElementById('addAccountForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        
        fetch(BASE_URL + '/account_ledger/add_account', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                alert("Account created! The page will refresh to load the new account.");
                location.reload();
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
        let accountId = document.getElementById('form_account_id').value;
        
        let formData = new FormData();
        formData.append('id', txId);
        formData.append('account_id', accountId);
        
        fetch(BASE_URL + '/account_ledger/delete', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                clearForm();
                fetchLedgerData(accountId);
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});

function fetchLedgerData(accountId) {
    fetch(`${BASE_URL}/account_ledger/fetch?account_id=${accountId}`)
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                // Update Account details text
                document.getElementById('accPhone').textContent = data.account.phone || 'N/A';
                document.getElementById('accAddress').textContent = data.account.address || 'N/A';
                document.getElementById('accOpening').textContent = formatCurrency(data.opening_balance);
                
                renderTable(data);
                updateTotalPanel(data);
            }
        })
        .catch(error => console.error('Error fetching data:', error));
}

function renderTable(data) {
    let tbody = document.getElementById('ledgerTbody');
    let tfoot = document.getElementById('ledgerTfoot');
    
    tbody.innerHTML = '';
    
    // Opening Balance Row
    let trOpen = document.createElement('tr');
    trOpen.className = 'bg-light';
    let openStatus = data.opening_balance > 0 ? 'Dr' : (data.opening_balance < 0 ? 'Cr' : '');
    trOpen.innerHTML = `
        <td colspan="3" class="text-end fw-bold">Opening Balance:</td>
        <td></td>
        <td></td>
        <td class="fw-bold">${openStatus}</td>
        <td class="fw-bold">${formatCurrency(Math.abs(data.opening_balance))}</td>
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
                <td>${escapeHtml(tx.reference_no || '')}</td>
                <td class="text-danger">${debitStr}</td>
                <td class="text-success">${creditStr}</td>
                <td class="fw-bold ${tx.balance_status === 'Dr' ? 'text-danger' : 'text-success'}">${tx.balance_status}</td>
                <td class="fw-bold">${formatCurrency(Math.abs(tx.dynamic_balance))}</td>
                <td><small>${escapeHtml(tx.remarks || '')}</small></td>
            `;
            tbody.appendChild(tr);
        });
    } else {
        let trEmpty = document.createElement('tr');
        trEmpty.innerHTML = `<td colspan="8" class="text-center text-muted py-4">No transactions recorded for this account.</td>`;
        tbody.appendChild(trEmpty);
    }
    
    // Footer
    tfoot.innerHTML = `
        <tr class="bg-light">
            <td colspan="3" class="text-end fw-bold">Totals:</td>
            <td class="fw-bold text-danger">${formatCurrency(data.total_debit)}</td>
            <td class="fw-bold text-success">${formatCurrency(data.total_credit)}</td>
            <td class="fw-bold ${data.closing_status === 'Dr' ? 'text-danger' : 'text-success'}">${data.closing_status}</td>
            <td class="fw-bold">${formatCurrency(Math.abs(data.closing_balance))}</td>
            <td></td>
        </tr>
    `;
}

function updateTotalPanel(data) {
    let balEl = document.getElementById('liveCurrentBalance');
    balEl.textContent = formatCurrency(Math.abs(data.closing_balance)) + ' ' + data.closing_status;
    
    if(data.closing_status === 'Dr') {
        balEl.className = 'fw-bold text-danger'; // Usually Debit is an asset (Customer owes us) -> But in some conventions red means owe. The prompt says: Green if Debit Balance, Red if Credit Balance. Wait. "Green if Debit Balance, Red if Credit Balance". Let's fix this.
        balEl.className = 'fw-bold text-success';
    } else if(data.closing_status === 'Cr') {
        balEl.className = 'fw-bold text-danger';
    } else {
        balEl.className = 'fw-bold text-dark';
    }
    
    document.getElementById('liveTotalDebit').textContent = formatCurrency(data.total_debit);
    document.getElementById('liveTotalCredit').textContent = formatCurrency(data.total_credit);
}

function populateForm(tx) {
    document.getElementById('tx_id').value = tx.id;
    document.getElementById('transaction_date').value = tx.transaction_date;
    document.getElementById('description').value = tx.description;
    document.getElementById('reference_no').value = tx.reference_no;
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
    
    // Only reset certain fields so we don't wipe out account_id or date if we just want a new row
    document.getElementById('description').value = '';
    document.getElementById('reference_no').value = '';
    document.getElementById('debit').value = '';
    document.getElementById('credit').value = '';
    document.getElementById('remarks').value = '';
    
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
