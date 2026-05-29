<x-layouts.app title="Checkout">
    <h1 class="text-2xl font-bold">Checkout</h1>

    <div class="mt-6 grid gap-8 lg:grid-cols-3">
        <form action="{{ route('checkout.store') }}" method="POST" class="lg:col-span-2 space-y-4">
            @csrf
            <div>
                <label class="text-sm font-semibold">Delivery Address</label>
                <input type="text" name="delivery_address" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="text-sm font-semibold">Phone Number</label>
                <input type="text" name="phone_number" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div class="bg-red-50 border border-red-100 rounded-lg p-4 text-sm text-gray-700">
                Pay securely with Paystack. You will be redirected to complete your payment.
            </div>
            <x-primary-button>Pay with Paystack</x-primary-button>
        </form>

        <aside class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
            <h2 class="font-semibold">Order Summary</h2>
            @foreach($cart as $item)
                <div class="flex justify-between text-sm">
                    <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                    <span>₦{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                </div>
            @endforeach
        </aside>
    </div>
</x-layouts.app>
