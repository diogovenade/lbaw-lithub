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

function setupProfilePictureChange() {
    const changePictureButton = document.getElementById('change-profile-picture');
    const profilePictureInput = document.getElementById('profile-picture-input');
    const profileForm = document.getElementById('profile-form');

    if (changePictureButton && profilePictureInput && profileForm) {
        changePictureButton.addEventListener('click', function () {
            profilePictureInput.click();
        });

        profilePictureInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const profilePicture = document.querySelector('.profile-picture img');
                    profilePicture.src = e.target.result;
                };
                reader.readAsDataURL(file);

                profileForm.submit();
            }
        });
    }
}

function initializeProfilePage() {
    hideSuccessMessage();
    hidePasswordErrorMessage();
    hidePasswordMismatchError();
    setupFormValidation();
    setupProfilePictureChange();
}

document.addEventListener('DOMContentLoaded', initializeProfilePage);