document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_type"]');
    const paymentDetails = document.querySelectorAll('.payment-details');

    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            paymentDetails.forEach(detail => detail.style.display = 'none');
            document.getElementById(`${this.value.toLowerCase()}-details`).style.display = 'block';
        });
    });
});