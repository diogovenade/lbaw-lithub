document.addEventListener("DOMContentLoaded", () => {
    const editButton = document.querySelector('.edit-button');
    editButton.addEventListener('click', () => {
        const reviewId = editButton.getAttribute('data-review-id');
        const reviewElement = document.querySelector(`.single_review[data-review-id="${reviewId}"]`);
        const commentElement = reviewElement.querySelector('.review-comment');
        const editForm = reviewElement.querySelector('.edit-form');
        const deleteButton = document.querySelector('.delete-button');
        editButton.style.display = 'none';
        deleteButton.style.display = 'none';
        commentElement.style.display = 'none';
        editForm.style.display = 'block';
    });

    const cancelButton = document.querySelector('.cancel-button');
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
    })
});
