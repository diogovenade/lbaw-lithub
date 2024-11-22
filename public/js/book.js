document.addEventListener('DOMContentLoaded', function() {
    const addToCartButton = document.querySelector('#add-to-cart-button');

    if (addToCartButton) {
        addToCartButton.addEventListener('click', function(event) {
            event.preventDefault(); 

            const bookId = this.dataset.bookId;
            const isLoggedIn = this.dataset.isLoggedIn === '1'; 

            if (!isLoggedIn) {
                window.location.href = '/login';
                return;
            }

            if (confirm('Do you really want to add this book to your cart?')) {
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
                    alert(data.message);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while adding the book to the cart.');
                });
            }
        });
    }
});