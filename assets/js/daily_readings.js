// assets/js/daily_readings.js

let activeNozzles = [];
let monthData = {};

document.addEventListener('DOMContentLoaded', function() {
    
    // Initial fetch for the month
    fetchMonthData();

    // Month filter change
    document.getElementById('monthFilter').addEventListener('change', function() {
        fetchMonthData(this.value);
    });

    // Load form for specific date
    document.getElementById('btnLoadPrev').addEventListener('click', function() {
        let date = document.getElementById('reading_date').value;
        loadForm(date);
    });

    // Form submission
    document.getElementById('dailyReadingForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        
        fetch(BASE_URL + '/daily_readings/store', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('nozzleInputsContainer').classList.add('d-none');
                fetchMonthData(document.getElementById('monthFilter').value);
                alert("Saved successfully!");
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});

function fetchMonthData(month = null) {
    if(!month) month = document.getElementById('monthFilter').value;
    
    fetch(`${BASE_URL}/daily_readings/fetch?month=${month}`)
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                activeNozzles = data.nozzles;
                monthData = data.readings;
                
                buildRegisterHeaders();
                renderRegisterTable();
                calculateMonthlySummary();
            }
        })
        .catch(error => console.error('Error fetching data:', error));
}

function loadForm(date) {
    fetch(`${BASE_URL}/daily_readings/get_previous?date=${date}`)
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                buildEntryForm(data.data);
                document.getElementById('nozzleInputsContainer').classList.remove('d-none');
            }
        })
        .catch(error => console.error('Error loading form:', error));
}

function buildEntryForm(nozzleData) {
    let topHeader = '';
    let bottomHeader = '';
    let tr = document.createElement('tr');
    
    activeNozzles.forEach(n => {
        topHeader += `<th colspan="5" class="col-group-divider">${n.name} <br><small>(${n.product_name})</small></th>`;
        bottomHeader += `<th>Prev</th><th>Today</th><th>Net</th><th>Amount</th><th class="col-group-divider">Operator</th>`;
        
        let d = nozzleData[n.id];
        let idStr = d.id ? `<input type="hidden" name="nozzles[${n.id}][id]" value="${d.id}">` : '';
        
        tr.innerHTML += `
            <td>
                ${idStr}
                <input type="hidden" name="nozzles[${n.id}][rate]" value="${d.rate}">
                <input type="number" step="0.01" class="form-control form-control-sm text-end prev-input" name="nozzles[${n.id}][previous_reading]" value="${d.previous_reading}" readonly tabindex="-1">
            </td>
            <td>
                <input type="number" step="0.01" class="form-control form-control-sm text-end today-input" name="nozzles[${n.id}][today_reading]" value="${d.today_reading || ''}" oninput="calcNet(this)">
            </td>
            <td>
                <input type="number" step="0.01" class="form-control form-control-sm text-end text-danger fw-bold net-input" value="${d.net_sale_liters || '0.00'}" readonly tabindex="-1">
            </td>
            <td>
                <input type="number" step="0.01" class="form-control form-control-sm text-end text-success fw-bold amount-input" value="${d.sale_amount || '0.00'}" readonly tabindex="-1">
            </td>
            <td class="col-group-divider">
                <input type="text" class="form-control form-control-sm" name="nozzles[${n.id}][operator_name]" value="${d.operator_name || ''}" placeholder="Operator">
            </td>
        `;
    });
    
    document.getElementById('entryHeaderTop').innerHTML = topHeader;
    document.getElementById('entryHeaderBottom').innerHTML = bottomHeader;
    
    let tbody = document.getElementById('entryTbody');
    tbody.innerHTML = '';
    tbody.appendChild(tr);
}

function calcNet(input) {
    let td = input.closest('td');
    let prev = parseFloat(td.previousElementSibling.querySelector('.prev-input').value) || 0;
    let today = parseFloat(input.value) || 0;
    
    let rate = parseFloat(td.previousElementSibling.querySelector('input[name*="[rate]"]').value) || 0;
    
    let netInput = td.nextElementSibling.querySelector('.net-input');
    let amountInput = td.nextElementSibling.nextElementSibling.querySelector('.amount-input');
    
    if (today >= prev && today > 0) {
        let net = (today - prev);
        netInput.value = net.toFixed(2);
        amountInput.value = (net * rate).toFixed(2);
    } else {
        netInput.value = '0.00';
        amountInput.value = '0.00';
    }
}

function buildRegisterHeaders() {
    let topHeader = '<th rowspan="2" style="vertical-align: middle; width: 100px;" class="sticky-col">Date</th>';
    let bottomHeader = '';
    
    activeNozzles.forEach(n => {
        let color = n.product_name.includes('PMG') || n.product_name.includes('Petrol') ? '#0d6efd' : '#dc3545';
        topHeader += `<th colspan="5" class="col-group-divider" style="background-color: ${color} !important;">${n.name} <br><small>(${n.product_name})</small></th>`;
        bottomHeader += `<th style="background-color: ${color} !important;">Prev</th><th style="background-color: ${color} !important;">Today</th><th style="background-color: ${color} !important;">Net</th><th style="background-color: ${color} !important;">Amount</th><th class="col-group-divider" style="background-color: ${color} !important;">Operator</th>`;
    });
    
    document.getElementById('registerHeaderTop').innerHTML = topHeader;
    document.getElementById('registerHeaderBottom').innerHTML = bottomHeader;
}

function renderRegisterTable() {
    let tbody = document.getElementById('registerTbody');
    tbody.innerHTML = '';
    
    let dates = Object.keys(monthData).sort((a,b) => new Date(b) - new Date(a));
    
    if (dates.length === 0) {
        let cols = (activeNozzles.length * 3) + 1;
        tbody.innerHTML = `<tr><td colspan="${cols}" class="text-center text-muted py-4">No readings recorded this month.</td></tr>`;
        return;
    }
    
    dates.forEach(date => {
        let readings = monthData[date];
        let tr = document.createElement('tr');
        
        let dObj = new Date(date);
        let dateStr = dObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).replace(/ /g, '-');
        
        tr.innerHTML = `<td class="sticky-col fw-bold">${dateStr}</td>`;
        
        activeNozzles.forEach(n => {
            let r = readings[n.id];
            if (r) {
                tr.innerHTML += `
                    <td class="text-end">${parseFloat(r.previous_reading).toFixed(2)}</td>
                    <td class="text-end fw-bold">${parseFloat(r.today_reading).toFixed(2)}</td>
                    <td class="text-end text-danger fw-bold">${parseFloat(r.net_sale_liters).toFixed(2)}</td>
                    <td class="text-end text-success fw-bold">${parseFloat(r.sale_amount).toFixed(2)}</td>
                    <td class="text-center col-group-divider">${r.operator_name || '-'}</td>
                `;
            } else {
                tr.innerHTML += `
                    <td class="text-end text-muted">-</td>
                    <td class="text-end text-muted">-</td>
                    <td class="text-end text-muted">-</td>
                    <td class="text-end text-muted">-</td>
                    <td class="text-center text-muted col-group-divider">-</td>
                `;
            }
        });
        
        tbody.appendChild(tr);
    });
}

function calculateMonthlySummary() {
    let sumPmg = 0;
    let sumHsd = 0;
    let sumRevenue = 0;
    
    let dates = Object.keys(monthData);
    let totalDays = dates.length;
    
    dates.forEach(date => {
        let readings = monthData[date];
        activeNozzles.forEach(n => {
            let r = readings[n.id];
            if (r) {
                let net = parseFloat(r.net_sale_liters) || 0;
                let amt = parseFloat(r.sale_amount) || 0;
                
                if (n.product_name.includes('PMG') || n.product_name.includes('Petrol')) {
                    sumPmg += net;
                } else {
                    sumHsd += net;
                }
                
                sumRevenue += amt;
            }
        });
    });
    
    let sumFuel = sumPmg + sumHsd;
    let avg = activeNozzles.length > 0 ? (sumFuel / activeNozzles.length) : 0;
    
    document.getElementById('sumPmg').textContent = sumPmg.toFixed(2);
    document.getElementById('sumHsd').textContent = sumHsd.toFixed(2);
    document.getElementById('sumFuel').textContent = sumFuel.toFixed(2);
    document.getElementById('sumRevenue').textContent = 'Rs ' + sumRevenue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    document.getElementById('sumAvg').textContent = avg.toFixed(2);
}
