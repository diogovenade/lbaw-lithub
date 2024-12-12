document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-user').forEach(button => {
        button.addEventListener('click', function () {
            const userId = this.getAttribute('data-user-id');
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                document.getElementById('delete-user-form-' + userId).submit();
            }
        });
    });    
});