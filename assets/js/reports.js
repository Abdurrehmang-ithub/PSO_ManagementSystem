// assets/js/reports.js

let dataTable;
let currentReportType = 'daily_sales';

document.addEventListener('DOMContentLoaded', function() {
    
    // Initial Load
    fetchReportData();

    // Report Card Selection
    document.querySelectorAll('.report-card').forEach(card => {
        card.addEventListener('click', function() {
            // Update active state
            document.querySelectorAll('.report-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            
            // Set current report type
            currentReportType = this.getAttribute('data-report');
            
            // Show/Hide specific filters
            if(currentReportType === 'bank_ledger') {
                document.getElementById('bankFilterDiv').classList.remove('d-none');
            } else {
                document.getElementById('bankFilterDiv').classList.add('d-none');
            }
            
            // Fetch immediately upon switching
            fetchReportData();
        });
    });

    // Form Submission for Filters
    document.getElementById('filterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        fetchReportData();
    });

});

function fetchReportData() {
    let formData = new FormData(document.getElementById('filterForm'));
    formData.append('report_type', currentReportType);
    
    // Update Print Header Data
    let sDate = document.getElementById('start_date').value;
    let eDate = document.getElementById('end_date').value;
    let ds = new Date(sDate).toLocaleDateString('en-GB');
    let de = new Date(eDate).toLocaleDateString('en-GB');
    document.getElementById('printDateRange').textContent = ds + ' to ' + de;

    fetch(BASE_URL + '/reports/fetch', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            document.getElementById('reportTitleHeader').textContent = data.title;
            document.getElementById('printReportTitle').textContent = data.title;
            
            renderDataTable(data.columns, data.data, data.title);
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error fetching report:', error));
}

function renderDataTable(columns, dataRows, title) {
    // Destroy existing table instance if exists
    if ($.fn.DataTable.isDataTable('#reportTable')) {
        $('#reportTable').DataTable().destroy();
        $('#reportTable').empty(); // Clear DOM
    } else {
        $('#reportTable').empty();
    }
    
    // Build Header
    let thead = '<thead><tr>';
    columns.forEach(col => {
        thead += `<th>${col}</th>`;
    });
    thead += '</tr></thead>';
    $('#reportTable').append(thead);
    
    // Build Body
    let tbody = '<tbody>';
    dataRows.forEach(row => {
        tbody += '<tr>';
        row.forEach(cell => {
            tbody += `<td>${cell}</td>`;
        });
        tbody += '</tr>';
    });
    tbody += '</tbody>';
    $('#reportTable').append(tbody);

    // Initialize DataTable
    dataTable = $('#reportTable').DataTable({
        dom: "<'row mb-3'<'col-sm-12 col-md-4'B><'col-sm-12 col-md-4 text-center'l><'col-sm-12 col-md-4'f>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        buttons: [
            {
                extend: 'excel',
                className: 'btn btn-sm btn-success',
                text: '<i class="fas fa-file-excel"></i> Excel',
                title: 'PAF BASE RAFIQUI - ' + title
            },
            {
                extend: 'pdf',
                className: 'btn btn-sm btn-danger',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                title: 'PAF BASE RAFIQUI - ' + title,
                orientation: 'landscape',
                pageSize: 'A4'
            },
            {
                extend: 'print',
                className: 'btn btn-sm btn-primary',
                text: '<i class="fas fa-print"></i> Print',
                title: '',
                messageTop: document.getElementById('reportHeaderPrint').innerHTML
            }
        ],
        pageLength: 25,
        lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
        ordering: false // Disable initial sorting to keep SQL ORDER BY
    });
}
