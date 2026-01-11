<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaypalController extends Controller
{
    protected $paypalService;

    public function __construct(\App\Services\PayPalService $paypalService)
    {
        $this->paypalService = $paypalService;
    }

    public function payment(Request $request)
    {
        // Validate request inputs if necessary, e.g., amount
        $amount = $request->input('amount');
        
        if (!$amount) {
             return response()->json(['error' => 'Amount is required'], 400); 
        }

        $order = $this->paypalService->createOrder($amount);

        if ($order && isset($order['links'])) {
            foreach ($order['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    // For API usage, we might want to return the approval link
                    if ($request->wantsJson()) {
                         return response()->json([
                            'approval_url' => $link['href'],
                            'order_id' => $order['id']
                        ]);
                    }
                    return redirect()->away($link['href']);
                }
            }
        }

        return redirect()->back()->with('error', 'Something went wrong with PayPal.');
    }

    public function success(Request $request)
    {
        $orderId = $request->query('token');
        $capture = $this->paypalService->captureOrder($orderId);

        if ($capture && $capture['status'] === 'COMPLETED') {
            // Get booking number from session or request
            $bookingNumber = session('booking_number') ?? $request->query('booking_number');
            
            if ($bookingNumber) {
                $reservation = \App\Models\Reservation::where('booking_number', $bookingNumber)->first();
                
                if ($reservation) {
                    $reservation->update([
                        'payment_status' => 'paid',
                        'payment_transaction_id' => $capture['id'] ?? $orderId,
                        'payment_completed_at' => now(),
                        'status' => 'upcoming', // Auto-confirm booking
                    ]);
                }
            }
            
            return response()->json([
                'status' => 'success',
                'message' => 'Payment completed successfully',
                'booking_number' => $bookingNumber,
                'data' => $capture
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Payment failed or cancelled'
        ]);
    }

    public function cancel()
    {
         return response()->json([
            'status' => 'cancelled',
            'message' => 'Payment cancelled by user'
        ]);
    }
}
