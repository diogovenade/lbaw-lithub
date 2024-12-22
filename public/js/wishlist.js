document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.wishlist-heart').forEach(button => {
        button.addEventListener('click', function() {
            const bookId = this.dataset.bookId;
            const action = this.classList.contains('filled-heart') ? 'remove' : 'add';
            const contextElement = this.closest('[data-context]');
            const context = contextElement ? contextElement.dataset.context : null;

            fetch(`/wishlist/${action}/${bookId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (action === 'remove') {
                        this.classList.remove('filled-heart');
                        this.querySelector('i').classList.remove('fa-solid');
                        this.querySelector('i').classList.add('fa-regular');
                        if (context === 'wishlist') {
                            contextElement.remove();
                        }
                    } else {
                        this.classList.add('filled-heart');
                        this.querySelector('i').classList.remove('fa-regular');
                        this.querySelector('i').classList.add('fa-solid');
                    }
                }else{
                    alert("wishlist didn't respond")
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
});