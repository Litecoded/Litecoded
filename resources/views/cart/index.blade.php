<x-layouts.app title="Your Cart">
    <h1 class="text-2xl font-bold">Shopping Cart</h1>

    @if(empty($cart))
        <p class="mt-4 text-gray-600">Your cart is empty. Browse products to start an order.</p>
    @else
        <div class="mt-6 space-y-4">
            @foreach($cart as $item)
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border border-gray-200 rounded-xl p-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=200&q=80' }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-lg object-cover">
                        <div>
                            <h2 class="font-semibold">{{ $item['name'] }}</h2>
                            <p class="text-sm text-gray-500">₦{{ number_format($item['price'], 2) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-20 border border-gray-300 rounded-lg px-3 py-2">
                            <x-primary-button class="w-auto">Update</x-primary-button>
                        </form>
                        <form action="{{ route('cart.destroy', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm text-red-600">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('checkout.index') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-[#D32F2F] text-white font-semibold">Proceed to Checkout</a>
        </div>
    @endif
</x-layouts.app>
