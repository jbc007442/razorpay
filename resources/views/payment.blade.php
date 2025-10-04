<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Razorpay Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

</head>
<body>
    <h1>Payment Page</h1>
    <button id="payBtn">Pay Now</button>

    <script>
        document.getElementById('payBtn').onclick = function() {
            // Get CSRF token from the meta tag
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Send request to backend to create the order
            axios.post('/create-order', {
                amount: 500 // The amount to pay (in INR)
            }, {
                headers: {
                    'X-CSRF-TOKEN': token
                }
            })
            .then(response => {
                if (response.data.order_id) {
                    var options = {
                        key: '{{ $razorpayKey }}', // Razorpay Key ID passed from server-side (Laravel)
                        amount: 5, // amount in paise (500 INR)
                        currency: 'INR',
                        name: 'My Company',
                        description: 'Payment for Order',
                        image: 'https://your-logo.png', // Replace with your company logo
                        order_id: response.data.order_id, // The order ID received from backend
                        handler: function(response) {
                            // Send the payment details to the backend for verification
                            axios.post('/verify-payment', {
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature
                            })
                            .then(result => {
                                if (result.data.success) {
                                    alert('Payment Successful');
                                } else {
                                    alert('Payment Verification Failed');
                                }
                            });
                        },
                        prefill: {
                            name: 'John Doe', // Replace with dynamic user name
                            email: 'john.doe@example.com', // Replace with dynamic email
                            contact: '9876543210', // Replace with dynamic contact number
                        },
                        theme: {
                            color: "#F37254" // Customize the Razorpay checkout button color
                        }
                    };

                    var rzp1 = new Razorpay(options);
                    rzp1.open();
                } else {
                    alert('Error creating order, please try again later.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('There was an error creating the order.');
            });
        };
    </script>
</body>
</html>
