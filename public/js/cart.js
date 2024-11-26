document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.cart-item-quantity button').forEach(button => {
        button.addEventListener('click', function() {
            const cartItemId = this.closest('.cart-item').dataset.id;
            const action = this.textContent.trim();
            const quantityElement = this.closest('.cart-item-quantity').querySelector('span');
            let quantity = parseInt(quantityElement.textContent);

            if (action === '+') {
                quantity++;
            } else if (action === '-' && quantity > 1) {
                quantity--;
            }

            console.log(`Updating quantity for cart item ${cartItemId} to ${quantity}`);

            fetch(`/cart/update/${cartItemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ quantity })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    quantityElement.textContent = quantity;
                } else {
                    alert(data.message || 'Failed to update quantity');
                }
            });
        });
    });
    
    document.querySelectorAll('.remove-button').forEach(button => {
        button.addEventListener('click', function() {
            const cartItemId = this.closest('.cart-item').dataset.id;

            console.log(`Removing cart item ${cartItemId}`);

            fetch(`/cart/remove/${cartItemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.closest('.cart-item').remove();
                } else {
                    alert(data.message || 'Failed to remove item');
                }
            });
        });
    });
});