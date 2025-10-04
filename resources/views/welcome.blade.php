<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Razorpay Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <h1>Payment Page</h1>
    <button id="payBtn">Pay Now</button>

    <script>
        // Event handler for the 'Pay Now' button
        document.getElementById('payBtn').onclick = function() {
            // Send a request to the backend to create an order
            fetch('/create-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    amount: 500 // The amount to pay in INR (500 INR = 50000 paise)
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.order_id) {
                    var options = {
                        key: '{{ $razorpayKey }}', // Razorpay Key ID passed from server-side (Laravel)
                        amount: 50000, // amount in paise (500 INR)
                        currency: 'INR',
                        name: 'My Company',
                        description: 'Payment for Order',
                        image: 'https://your-logo.png', // Replace with your company logo
                        order_id: data.order_id, // The order ID received from backend
                        handler: function(response) {
                            // Send the payment details to the backend for verification
                            fetch('/verify-payment', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    razorpay_payment_id: response.razorpay_payment_id,
                                    razorpay_order_id: response.razorpay_order_id,
                                    razorpay_signature: response.razorpay_signature
                                })
                            })
                            .then(res => res.json())
                            .then(result => {
                                // Check the result and alert the user about payment success/failure
                                if (result.success) {
                                    alert('Payment Successful');
                                } else {
                                    alert('Payment Verification Failed');
                                }
                            });
                        },
                        prefill: {
                            name: 'John Doe', // Replace with dynamic user name
                            email: 'john.doe@example.com', // Replace with dynamic email
                            contact: '7999267389', // Replace with dynamic contact number
                        },
                        theme: {
                            color: "#F37254" // Customize the Razorpay checkout button color
                        }
                    };

                    // Create an instance of Razorpay with the provided options and open the checkout form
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
