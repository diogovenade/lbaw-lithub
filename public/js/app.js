document.addEventListener('DOMContentLoaded', () => {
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

    // Initial load
    updateCartCount();

    // Example: Update cart count after adding to the cart
    document.querySelectorAll('.add-to-cart-button').forEach(button => {
        button.addEventListener('click', () => {
            // Simulate adding to cart and update count
            setTimeout(updateCartCount, 500);
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    function hideAlerts() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.display = 'none';
            }, 5000);
        });
    }

    hideAlerts();
});
  