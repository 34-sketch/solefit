<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class PaymentController extends Controller
{
    public function stripe(Order $order)
    {
        $this->authorize('view', $order);

        if ($order->isPaid()) {
            return redirect()->route('order.show', $order)
                ->with('info', 'This order has already been paid.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'php',
                        'product_data' => [
                            'name' => 'Order ' . $order->order_number,
                        ],
                        'unit_amount' => $order->total * 100, // Convert to cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.stripe.success', $order) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.stripe.cancel', $order),
                'metadata' => [
                    'order_id' => $order->id,
                ],
            ]);

            return view('store.payment-stripe', compact('order', 'session'));

        } catch (\Exception $e) {
            return back()->with('error', 'Payment initialization failed: ' . $e->getMessage());
        }
    }

    public function stripeSuccess(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $sessionId = $request->get('session_id');

        if (!$sessionId) {
            return redirect()->route('order.show', $order)
                ->with('error', 'Invalid payment session.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = StripeSession::retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                // Update payment
                $payment = $order->payment;
                $payment->update([
                    'status' => 'completed',
                    'transaction_id' => $session->payment_intent,
                    'paid_at' => now(),
                    'payment_details' => json_encode($session),
                ]);

                // Update order status
                $order->updateStatus('paid');

                return redirect()->route('order.success', $order)
                    ->with('success', 'Payment successful!');
            }

        } catch (\Exception $e) {
            return redirect()->route('order.show', $order)
                ->with('error', 'Payment verification failed: ' . $e->getMessage());
        }

        return redirect()->route('order.show', $order)
            ->with('error', 'Payment was not completed.');
    }

    public function stripeCancel(Order $order)
    {
        $this->authorize('view', $order);

        return redirect()->route('order.show', $order)
            ->with('warning', 'Payment was cancelled. You can try again.');
    }

    public function paypal(Order $order)
    {
        $this->authorize('view', $order);

        if ($order->isPaid()) {
            return redirect()->route('order.show', $order)
                ->with('info', 'This order has already been paid.');
        }

        // PayPal integration would go here
        // For now, we'll show a placeholder view
        return view('store.payment-paypal', compact('order'));
    }

    public function paypalSuccess(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        // PayPal success handling would go here
        $payment = $order->payment;
        $payment->update([
            'status' => 'completed',
            'transaction_id' => $request->get('paymentId'),
            'paid_at' => now(),
        ]);

        $order->updateStatus('paid');

        return redirect()->route('order.success', $order)
            ->with('success', 'Payment successful!');
    }

    public function paypalCancel(Order $order)
    {
        $this->authorize('view', $order);

        return redirect()->route('order.show', $order)
            ->with('warning', 'Payment was cancelled. You can try again.');
    }
}
