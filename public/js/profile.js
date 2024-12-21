function hideSuccessMessage() {
    const successMessage = document.getElementById('success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 5000);
    }
}

function hidePasswordErrorMessage() {
    const errorMessage = document.getElementById('new_password-message');
    if (errorMessage) {
        setTimeout(() => {
            errorMessage.style.display = 'none';
        }, 5000);
    }
}

function hidePasswordMismatchError() {
    const passwordMismatchError = document.getElementById('password_mismatch-message');
    if (passwordMismatchError) {
        setTimeout(() => {
            passwordMismatchError.style.display = 'none';
        }, 5000);
    }
}

function setupFormValidation() {
    const form = document.getElementById('profile-form');
    const passwordMismatchError = document.getElementById('password_mismatch-message');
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

function hideImageSuccessMessage() {
    const imageSuccessMessage = document.getElementById('image-success-message');
    if (imageSuccessMessage) {
        setTimeout(() => {
            imageSuccessMessage.style.display = 'none';
        }, 5000);
    }
}

function hideImageErrorMessage() {
    const imageErrorMessage = document.getElementById('image-error-message');
    if (imageErrorMessage) {
        setTimeout(() => {
            imageErrorMessage.style.display = 'none';
        }, 5000);
    }
}

function resetModalContent() {
    const profilePictureInput = document.getElementById('profile-picture-input');
    const modalProfileImage = document.getElementById('modal-profile-image');

    profilePictureInput.value = '';

    modalProfileImage.src = modalProfileImage.getAttribute('data-original-src');
}


function initializeProfilePage() {
    hideSuccessMessage();
    hidePasswordErrorMessage();
    hidePasswordMismatchError();
    hideImageSuccessMessage();
    hideImageErrorMessage();
    setupFormValidation();

    const profilePictureInput = document.getElementById('profile-picture-input');
    const modalProfileImage = document.getElementById('modal-profile-image');

    modalProfileImage.setAttribute('data-original-src', modalProfileImage.src);

    profilePictureInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                modalProfileImage.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    var modal = document.getElementById("profilePictureModal");
    var btn = document.getElementById("change-picture-btn");
    var span = document.getElementsByClassName("close")[0];

    btn.onclick = function() {
        modal.style.display = "block";
    }

    span.onclick = function() {
        modal.style.display = "none";
        resetModalContent();
    }

    window.onclick = function(event) {
        if (event.target === modal) {
            modal.style.display = "none";
            resetModalContent();
        }
    }

    const editProfileBtn = document.getElementById('edit-profile-btn');
    const cancelEditBtn = document.getElementById('cancel-edit-btn');
    const profileSummary = document.querySelector('.profile-summary');
    const profileDetails = document.querySelector('.profile-details');

    editProfileBtn.addEventListener('click', function() {
        profileSummary.style.display = 'none';
        profileDetails.style.display = 'block';
    });

    cancelEditBtn.addEventListener('click', function() {
        profileDetails.style.display = 'none';
        profileSummary.style.display = 'flex';
    });
}

document.addEventListener('DOMContentLoaded', initializeProfilePage);

document.getElementById('delete-account').addEventListener('click', function () {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone')) {
        document.getElementById('delete-account-form').submit();
    }
});
