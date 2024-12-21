document.addEventListener('DOMContentLoaded', function () {
    const editBookButton = document.getElementById('edit-book-button');

    if (editBookButton) {
        editBookButton.addEventListener('click', function () {
            const bookId = this.dataset.bookId;
            window.location.href = `/editBook/${bookId}`;
        });
    }

    const addToCartButton = document.querySelectorAll('#add-to-cart-button');

    addToCartButton.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            const bookId = this.dataset.bookId;
            const isLoggedIn = this.dataset.isLoggedIn === '1';

            if (!isLoggedIn) {
                window.location.href = '/login';
                return;
            }
                fetch(`/cart/add`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ book_id: bookId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        updateCartCount();  // Dynamically update cart count and apply proper styling
                    } else {
                        alert(data.message || 'Failed to add book to cart.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while adding the book to the cart.');
                });
        });
    });

    // Function to update cart count dynamically
    function updateCartCount() {
        fetch('/cart/count', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                // Update the text content to reflect the current cart count
                cartCountElement.textContent = data.count;
                
                // Apply the CSS for the circle badge if there are items in the cart
                if (data.count > 0) {
                    cartCountElement.classList.add('circle-badge');
                    cartCountElement.style.display = 'inline-block'; // Ensure the cart is visible
                } else {
                    cartCountElement.classList.remove('circle-badge');
                    cartCountElement.style.display = 'none'; // Hide the cart count if empty
                }
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
    }

    // Initialize the cart count on page load (in case there are items already in the cart)
    updateCartCount();
    handleRemoveReview();

});

function handleRemoveReview(){
    let reviews = document.querySelectorAll('.remove-review-btn');
    reviews.forEach(button => {
        button.addEventListener('click',function (e) {
            e.preventDefault();

            let confirmBan;
            confirmBan = confirm("Are you sure you want to delete this review?");
            console.log(button)
            if (confirmBan) {
                const removeReviewForm = button.closest('.remove-user-form');
                removeReviewForm.submit();
            }
        })
    });
}
