document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('form');

    form.addEventListener('submit', function (event) {
        // Validate customer name
        var customerName = document.getElementById('customer_name').value;
        if (!validateName(customerName)) {
            alert('Please enter a valid customer name.');
            event.preventDefault();
            return;
        }

        // Validate customer email
        var customerEmail = document.getElementById('customer_email').value;
        if (!validateEmail(customerEmail)) {
            alert('Please enter a valid email address.');
            event.preventDefault();
            return;
        }

        // Validate phone number
        var phoneNumber = document.getElementById('phone_number').value;
        if (!validatePhoneNumber(phoneNumber)) {
            alert('Please enter a valid phone number.');
            event.preventDefault();
            return;
        }

        // Validate billing full name
        var billingFullName = document.getElementById('billing_full_name').value;
        if (!validateName(billingFullName)) {
            alert('Please enter a valid billing full name.');
            event.preventDefault();
            return;
        }

        // Validate billing address
        var billingAddress = document.getElementById('billing_address').value;
        if (!validateAddress(billingAddress)) {
            alert('Please enter a valid billing address.');
            event.preventDefault();
            return;
        }

        // Validate billing city
        var billingCity = document.getElementById('billing_city').value;
        if (!validateName(billingCity)) {
            alert('Please enter a valid billing city.');
            event.preventDefault();
            return;
        }

        // Validate billing state
        var billingState = document.getElementById('billing_state').value;
        if (!validateName(billingState)) {
            alert('Please enter a valid billing state/region.');
            event.preventDefault();
            return;
        }

        // Validate billing ZIP/Postal Code
        var billingZIP = document.getElementById('billing_zip').value;
        if (!validateZIP(billingZIP)) {
            alert('Please enter a valid billing ZIP/postal code.');
            event.preventDefault();
            return;
        }

        // Validate billing country
        var billingCountry = document.getElementById('billing_country').value;
        if (!validateName(billingCountry)) {
            alert('Please enter a valid billing country.');
            event.preventDefault();
            return;
        }

        // Validate cardholder name
        var cardholderName = document.getElementById('cardholder_name').value;
        if (!validateName(cardholderName)) {
            alert('Please enter a valid cardholder name.');
            event.preventDefault();
            return;
        }

        // Validate card number
        var cardNumber = document.getElementById('card_number').value;
        if (!validateCardNumber(cardNumber)) {
            alert('Please enter a valid card number.');
            event.preventDefault();
            return;
        }

        // Validate expiry date
        var expiryDate = document.getElementById('expiry_date').value;
        if (!validateExpiryDate(expiryDate)) {
            alert('Please enter a valid expiry date (MM/YY).');
            event.preventDefault();
            return;
        }

        // Validate CVV
        var cvv = document.getElementById('cvv').value;
        if (!validateCVV(cvv)) {
            alert('Please enter a valid CVV (3-4 digits).');
            event.preventDefault();
            return;
        }
    });

    // Function to validate name (alphabets and space)
    function validateName(name) {
        var regex = /^[a-zA-Z\s]+$/;
        return regex.test(name) && name.trim() !== ''; // Check for non-empty value
    }

    // Function to validate email
    function validateEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email) && email.trim() !== ''; // Check for non-empty value
    }

    // Function to validate phone number (10 digits)
    function validatePhoneNumber(phoneNumber) {
        var regex = /^\d{10}$/;
        return regex.test(phoneNumber) && phoneNumber.trim() !== ''; // Check for non-empty value
    }

    // Function to validate address (letters and numbers)
    function validateAddress(address) {
        var regex = /^[a-zA-Z0-9\s]+$/;
        return regex.test(address) && address.trim() !== ''; // Check for non-empty value
    }

    // Function to validate ZIP/Postal Code (digits, max 6)
    function validateZIP(zip) {
        var regex = /^\d{1,6}$/;
        return regex.test(zip) && zip.trim() !== ''; // Check for non-empty value
    }

    // Function to validate card number (16 digits)
    function validateCardNumber(cardNumber) {
        var regex = /^\d{16}$/;
        return regex.test(cardNumber) && cardNumber.trim() !== ''; // Check for non-empty value
    }

    // Function to validate expiry date (MM/YY)
    function validateExpiryDate(expiryDate) {
        var regex = /^(0[1-9]|1[0-2])\/\d{2}$/;
        return regex.test(expiryDate) && expiryDate.trim() !== ''; // Check for non-empty value
    }

    // Function to validate CVV (3-4 digits)
    function validateCVV(cvv) {
        var regex = /^\d{3,4}$/;
        return regex.test(cvv) && cvv.trim() !== ''; // Check for non-empty value
    }
});
