// assets/js/app.js

$(document).ready(function() {
    // Basic confirmation for delete actions
    $(document).on('click', '.btn-delete', function(e) {
        if(!confirm("Are you sure you want to delete this record? This action cannot be undone.")) {
            e.preventDefault();
        }
    });

    // Handle AJAX form submissions if needed in future modules
    // Will be populated as we build Daily Nozzle Register and others
});

// Helper function to format currency
function formatCurrency(num) {
    return 'Rs ' + parseFloat(num).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}
