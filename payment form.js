document.addEventListener('DOMContentLoaded', function () {
    var paymentForm = document.getElementById('payment-form');
    var submitButton = document.getElementById('submit-payment');
    var responseDiv = document.getElementById('payment-response');

    submitButton.addEventListener('click', function () {
        var cardNumber = document.getElementById('card-number').value;
        var cardExpiry = document.getElementById('card-expiry').value;
        var cardCVC = document.getElementById('card-cvc').value;

        // Validate card details (you can add more validation logic here)
        if (!cardNumber || !cardExpiry || !cardCVC) {
            responseDiv.innerHTML = 'Please fill in all the fields.';
            return;
        }

        // You can add additional validation checks here if needed

        // Submit the form via or proceed with the regular form submission
        paymentForm.submit();
    });
});
