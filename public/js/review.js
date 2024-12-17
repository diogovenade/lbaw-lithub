document.addEventListener("DOMContentLoaded", function () {
    const editButtons = document.querySelectorAll('.edit-button');
    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            const reviewElement = button.closest('.single_review');
            const commentElement = reviewElement.querySelector('.review-comment');
            const editForm = reviewElement.querySelector('.edit-form');
            const editButton = reviewElement.querySelector('.edit-button');
            const deleteButton = reviewElement.querySelector('.delete-button');

            editButton.style.display = 'none';
            deleteButton.style.display = 'none';
            commentElement.style.display = 'none';
            editForm.style.display = 'block';
        });
    });

    const cancelButtons = document.querySelectorAll('.cancel-button');
    cancelButtons.forEach(cancelButton => {
        cancelButton.addEventListener('click', () => {
            const reviewElement = cancelButton.closest('.single_review');
            const commentElement = reviewElement.querySelector('.review-comment');
            const editForm = reviewElement.querySelector('.edit-form');
            const editButton = reviewElement.querySelector('.edit-button');
            const deleteButton = reviewElement.querySelector('.delete-button');

            editButton.style.display = 'inline-block';
            deleteButton.style.display = 'inline-block';
            commentElement.style.display = 'block';
            editForm.style.display = 'none';
        });
    });

    const modal = document.getElementById('reviewModal');
    const btn = document.getElementById('add-review-button');
    const span = document.getElementsByClassName('close')[0];

    if (btn) {
        btn.addEventListener('click', function () {
            modal.style.display = 'block';
        });
    }

    if (span) {
        span.addEventListener('click', function () {
            modal.style.display = 'none';
        });
    }

    window.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
});