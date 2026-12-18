// assets/js/settings.js

document.addEventListener('DOMContentLoaded', function() {
    
    // Company Form Submit
    document.getElementById('companyForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        
        fetch(BASE_URL + '/settings/update_company', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire('Success!', data.message, 'success');
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        });
    });

    // Profile Form Submit
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        
        fetch(BASE_URL + '/settings/update_profile', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire('Success!', data.message, 'success');
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        });
    });

    // Password Form Submit
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let p1 = document.getElementById('new_pwd').value;
        let p2 = document.getElementById('confirm_pwd').value;
        
        if (p1 !== p2) {
            document.getElementById('pwd_error').classList.remove('d-none');
            return;
        }
        document.getElementById('pwd_error').classList.add('d-none');
        
        let formData = new FormData(this);
        
        fetch(BASE_URL + '/settings/change_password', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire('Success!', data.message, 'success');
                this.reset();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        });
    });

    // High Security Factory Reset Workflow
    document.getElementById('btn-factory-reset').addEventListener('click', function() {
        Swal.fire({
            title: 'WARNING!',
            text: 'You are about to initiate a Factory Reset. This will permanently delete all transactional data. Do you wish to continue?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, proceed to verification'
        }).then((result) => {
            if (result.isConfirmed) {
                
                // Step 2: Password Verification
                Swal.fire({
                    title: 'Authentication Required',
                    text: 'Please enter your Admin password to authorize this reset:',
                    input: 'password',
                    inputAttributes: {
                        autocapitalize: 'off'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Verify',
                    showLoaderOnConfirm: true
                }).then((pwdResult) => {
                    if (pwdResult.isConfirmed && pwdResult.value) {
                        
                        // Step 3: Confirmation Phrase
                        Swal.fire({
                            title: 'FINAL CONFIRMATION',
                            html: '<p class="text-danger">To confirm deletion, please type the phrase exactly as shown below:</p><strong>DELETE ALL</strong>',
                            input: 'text',
                            inputPlaceholder: 'Type here...',
                            showCancelButton: true,
                            confirmButtonColor: '#d33'
                        }).then((phraseResult) => {
                            if (phraseResult.isConfirmed) {
                                if (phraseResult.value === 'DELETE ALL') {
                                    // Execute Reset
                                    executeFactoryReset(pwdResult.value);
                                } else {
                                    Swal.fire('Aborted', 'The confirmation phrase did not match.', 'info');
                                }
                            }
                        });
                        
                    }
                });
                
            }
        });
    });
    
});

function executeFactoryReset(password) {
    Swal.fire({
        title: 'Resetting System...',
        text: 'Please wait while data is being wiped.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    let formData = new FormData();
    formData.append('password', password);
    
    fetch(BASE_URL + '/settings/factory_reset', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Reset Complete',
                text: data.message,
                confirmButtonText: 'Log Out'
            }).then(() => {
                window.location.href = BASE_URL + '/logout'; // Force logout after reset
            });
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(err => {
        Swal.fire('Error', 'A network error occurred.', 'error');
    });
}
