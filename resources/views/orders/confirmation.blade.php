<x-layouts.app title="Order Confirmation">
    <div class="bg-green-50 border border-green-100 rounded-xl p-6">
        <h1 class="text-2xl font-bold text-green-700">Order Confirmed</h1>
        <p class="text-sm text-gray-700 mt-2">Your order {{ $order->reference }} has been received. We will update you as it moves through delivery.</p>
    </div>

    <div class="mt-6 space-y-4">
        <h2 class="text-xl font-semibold">Order Items</h2>
        @foreach($order->items as $item)
            <div class="flex justify-between border border-gray-200 rounded-lg p-4">
                <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                <span>₦{{ number_format($item->line_total, 2) }}</span>
            </div>
        @endforeach
    </div>
</x-layouts.app>
