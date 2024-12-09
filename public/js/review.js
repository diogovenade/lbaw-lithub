function editReview(reviewId) {
    const reviewElement = document.querySelector(`.single_review[data-review-id="${reviewId}"]`);
    const commentElement = reviewElement.querySelector('.review-comment');
    const editForm = reviewElement.querySelector('.edit-form');
    commentElement.style.display = 'none';
    editForm.style.display = 'block';
}

document.addEventListener("DOMContentLoaded", () => {
    const editButtons = document.querySelectorAll('.edit-button');
    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            const reviewId = button.getAttribute('data-review-id');
            const reviewElement = document.querySelector(`.single_review[data-review-id="${reviewId}"]`);
            const commentElement = reviewElement.querySelector('.review-comment');
            const editForm = reviewElement.querySelector('.edit-form');
            commentElement.style.display = 'none';
            editForm.style.display = 'block';
        });
    });
});
