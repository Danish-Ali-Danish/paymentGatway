<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class StripeController extends Controller
{
    public function checkout() {
        return view('checkout');
    }

    public function payment(Request $request) {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $amount = $request->amount * 100; // dynamic amount in cents

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $amount,
                'currency' => 'usd',
                'payment_method' => $request->payment_method,
                'confirmation_method' => 'manual',
                'confirm' => true,
                    'return_url' => route('success'), // ✅ Add this line

            ]);

            return redirect()->route('success')->with('amount', $request->amount);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function success() {
        return view('success');
    }
}
