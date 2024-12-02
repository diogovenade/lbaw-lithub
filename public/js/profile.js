function hideSuccessMessage() {
    const successMessage = document.getElementById('success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 5000);
    }
}

function hidePasswordErrorMessage() {
    const errorMessage = document.getElementById('error-message');
    if (errorMessage) {
        setTimeout(() => {
            errorMessage.style.display = 'none';
        }, 5000);
    }
}

function hidePasswordMismatchError() {
    const passwordMismatchError = document.getElementById('password-mismatch-error');
    if (passwordMismatchError) {
        setTimeout(() => {
            passwordMismatchError.style.display = 'none';
        }, 5000);
    }
}

function setupFormValidation() {
    const form = document.getElementById('profile-form');
    const passwordMismatchError = document.getElementById('password-mismatch-error');
    if (form) {
        form.addEventListener('submit', function(event) {
            const newPassword = document.getElementById('new_password').value;
            const confirmNewPassword = document.getElementById('confirm_new_password').value;

            if (newPassword && newPassword !== confirmNewPassword) {
                event.preventDefault();
                passwordMismatchError.style.display = 'block';
                hidePasswordMismatchError();
            } else {
                passwordMismatchError.style.display = 'none';
            }
        });
    }
}

function initializeProfilePage() {
    hideSuccessMessage();
    hidePasswordErrorMessage();
    hidePasswordMismatchError();
    setupFormValidation();
}

document.addEventListener('DOMContentLoaded', initializeProfilePage);