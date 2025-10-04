<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use Illuminate\Http\Request;

class RazorpayController extends Controller
{
    /**
     * Show the payment form.
     */
    public function showPaymentForm()
    {
        // Return the view with Razorpay key passed from the server-side (Laravel)
        return view('payment')->with('razorpayKey', env('RAZORPAY_KEY_ID'));
    }

    /**
     * Handle Razorpay order creation
     */
    public function createOrder(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $orderData = [
            'receipt'         => 'order_rcptid_' . uniqid(),  // Generate a unique order receipt
            'amount'          => $request->amount * 100, // Razorpay expects amount in paise
            'currency'        => 'INR',
            'payment_capture' => 1 // Auto capture after payment
        ];

        try {
            // Create the order
            $order = $api->order->create($orderData);
            return response()->json(['order_id' => $order->id]);
        } catch (\Exception $e) {
            // Return error if order creation fails
            return response()->json(['error' => 'Failed to create order: ' . $e->getMessage()]);
        }
    }

    /**
     * Verify Razorpay payment
     */
    public function verifyPayment(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        // Get the payment details from the frontend
        $paymentId = $request->razorpay_payment_id;
        $orderId = $request->razorpay_order_id;
        $signature = $request->razorpay_signature;

        // Generate the signature based on the order and payment details
        $generated_signature = hash_hmac('sha256', $orderId . "|" . $paymentId, env('RAZORPAY_KEY_SECRET'));

        // Check if the generated signature matches the one received from Razorpay
        if ($generated_signature == $signature) {
            // Payment is successful, you can handle further operations like storing the payment info in the database.
            return response()->json(['success' => 'Payment successful']);
        } else {
            // Payment verification failed
            return response()->json(['error' => 'Payment verification failed']);
        }
    }
}
