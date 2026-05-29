<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        return view('checkout.index', [
            'cart' => $request->session()->get('cart', []),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'delivery_address' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20'],
        ]);

        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        $reference = 'QGAS-' . Str::upper(Str::random(10));

        $payment = Payment::create([
            'provider' => 'paystack',
            'reference' => $reference,
            'amount' => $total,
            'status' => 'pending',
        ]);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'reference' => $reference,
            'status' => 'Pending',
            'delivery_address' => $validated['delivery_address'],
            'phone_number' => $validated['phone_number'],
            'total_amount' => $total,
            'payment_id' => $payment->id ?? null,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'line_total' => $item['price'] * $item['quantity'],
            ]);
        }

        // Initialize Paystack transaction.
        $response = Http::withToken(config('services.paystack.secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email' => $request->user()->email,
                'amount' => $total * 100,
                'reference' => $reference,
                'callback_url' => route('orders.confirmation', $order),
            ]);

        if (! $response->successful()) {
            return back()->with('error', 'Payment initialization failed. Please try again.');
        }

        $authorizationUrl = data_get($response->json(), 'data.authorization_url');

        return redirect()->away($authorizationUrl);
    }
}
