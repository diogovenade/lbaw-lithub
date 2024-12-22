document.addEventListener('DOMContentLoaded', function () {
    // Handle Quantity Increment and Decrement
    document.querySelectorAll('.quantity-increment, .quantity-decrement').forEach(button => {
        button.addEventListener('click', function () {
            const row = this.closest('tr');
            const cartItemId = row.dataset.id;
            const quantityElement = row.querySelector('.quantity');
            const priceElement = row.querySelector('td:nth-child(4)');
            const price = parseFloat(priceElement.dataset.price);

            let quantity = parseInt(quantityElement.textContent);
            if (isNaN(quantity)) quantity = 1;

            const action = this.classList.contains('quantity-increment') ? 'increment' : 'decrement';

            
            // Send the updated quantity to the server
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
                        updateCartCount(); // Update the cart count in the header
                        if (action === 'increment') {
                            quantity++;
                        } else if (action === 'decrement' && quantity > 1) {
                            quantity--;
                        }
            
                        // Update the UI for the quantity
                        quantityElement.textContent = quantity;
            
                        // Calculate the new total for this item
                        const itemTotal = (price * quantity).toFixed(2);
                        priceElement.textContent = `$${itemTotal}`;
            
                        // Recalculate the total price immediately on the frontend
                        updateTotal(); // Update the total after changing this item's price
            
                    } else {
                        alert(data.message || 'Failed to update quantity');
                    }
                })
                .catch(error => {
                    console.error('Error updating quantity:', error);
                    alert('An error occurred while updating the cart.');
                });
        });
    });


    // Handle Remove Button
    document.querySelectorAll('.remove-button').forEach(button => {
        button.addEventListener('click', function () {
            const row = this.closest('tr');
            const cartItemId = row.dataset.id;

            // Add confirmation prompt
            if (!confirm('Are you sure you want to remove this book from the cart?')) {
                return; // Exit the function if the user cancels
            }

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
                        row.remove(); // Remove the row from the table
                        updateTotal(); // Recalculate total
                        updateCartCount(); // Update the cart count in the header
                    } else {
                        alert(data.message || 'Failed to remove item');
                    }
                })
                .catch(error => {
                    console.error('Error removing item:', error);
                    alert('An error occurred while removing the item.');
                });
        });
    });

    // Recalculate the Total Price
    function updateTotal() {
        let total = 0;
        document.querySelectorAll('tbody tr').forEach(row => {
            const priceElement = row.querySelector('td:nth-child(4)');
            const itemTotalText = priceElement.textContent.replace('$', '');
            const itemTotal = parseFloat(itemTotalText);

            if (!isNaN(itemTotal)) {
                total += itemTotal;
            }
        });
        const totalElement = document.querySelector('tfoot tr td:last-child');
        if (totalElement) {
            totalElement.innerHTML = `<strong>$${total.toFixed(2)}</strong>`;
        }
    }


    // Update Cart Item Count in Header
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
                const count = data.count;
                cartCountElement.textContent = count > 99 ? '+99' : count;
                cartCountElement.style.display = count > 0 ? 'inline-flex' : 'none';
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
    }

    // Initial Load: Update Cart Count
    updateCartCount();
});
