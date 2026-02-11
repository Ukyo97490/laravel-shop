<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    public function createCheckoutSession(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string',
            'shipping_address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'country' => 'required|string'
        ]);

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Votre panier est vide');
        }

        // Calculer le total
        $total = 0;
        $lineItems = [];

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                    'unit_amount' => $item['price'] * 100, // Stripe utilise les centimes
                ],
                'quantity' => $item['quantity'],
            ];
        }

        // Créer la commande en base de données
        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'country' => $validated['country'],
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        // Créer les items de commande
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);

            // Réduire le stock
            $product = Product::find($item['id']);
            if ($product) {
                $product->decreaseStock($item['quantity']);
            }
        }

        // Créer la session Stripe Checkout
        try {
            $checkoutSession = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}&order_id=' . $order->id,
                'cancel_url' => route('payment.cancel') . '?order_id=' . $order->id,
                'customer_email' => $validated['customer_email'],
                'metadata' => [
                    'order_id' => $order->id
                ]
            ]);

            return redirect($checkoutSession->url);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création de la session de paiement: ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        $orderId = $request->get('order_id');

        if ($sessionId && $orderId) {
            $order = Order::find($orderId);
            
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'stripe_payment_id' => $sessionId,
                    'status' => 'processing'
                ]);

                // Vider le panier
                Session::forget('cart');

                return view('front.success', compact('order'));
            }
        }

        return redirect()->route('shop.index');
    }

    public function cancel(Request $request)
    {
        $orderId = $request->get('order_id');
        
        if ($orderId) {
            $order = Order::find($orderId);
            
            if ($order) {
                $order->update([
                    'status' => 'cancelled'
                ]);
            }
        }

        return view('front.cancel');
    }
}
