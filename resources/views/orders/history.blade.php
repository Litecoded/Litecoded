<x-layouts.app title="Order History">
    <h1 class="text-2xl font-bold">Order History</h1>

    <div class="mt-6 space-y-4">
        @forelse($orders as $order)
            <div class="border border-gray-200 rounded-xl p-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                    <div>
                        <h2 class="font-semibold">Order {{ $order->reference }}</h2>
                        <p class="text-sm text-gray-500">Status: {{ $order->status }}</p>
                    </div>
                    <span class="font-semibold text-[#D32F2F]">₦{{ number_format($order->total_amount, 2) }}</span>
                </div>
                <div class="mt-3 text-sm text-gray-600">
                    {{ $order->delivery_address }} · {{ $order->phone_number }}
                </div>
            </div>
        @empty
            <p class="text-gray-600">No orders yet. Start by ordering your first cylinder!</p>
        @endforelse
    </div>
</x-layouts.app>
