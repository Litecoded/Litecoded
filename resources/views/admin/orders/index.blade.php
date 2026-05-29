<x-layouts.app title="Manage Orders">
    <h1 class="text-2xl font-bold">Orders</h1>

    <div class="mt-6 space-y-4">
        @foreach($orders as $order)
            <div class="border border-gray-200 rounded-xl p-4 space-y-3">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                    <div>
                        <h2 class="font-semibold">{{ $order->reference }}</h2>
                        <p class="text-sm text-gray-500">Customer: {{ $order->user->name ?? 'N/A' }}</p>
                    </div>
                    <span class="font-semibold text-[#D32F2F]">₦{{ number_format($order->total_amount, 2) }}</span>
                </div>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex flex-wrap items-center gap-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="border border-gray-300 rounded-lg px-3 py-2">
                        @foreach(['Pending', 'Processing', 'Delivered'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    <button class="px-4 py-2 rounded-lg bg-[#D32F2F] text-white">Update Status</button>
                </form>
            </div>
        @endforeach
    </div>
</x-layouts.app>
