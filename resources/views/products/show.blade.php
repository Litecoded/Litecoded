<x-layouts.app :title="$product->name">
    <div class="grid gap-8 md:grid-cols-2">
        <img src="{{ $product->image_path ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $product->name }}" class="rounded-2xl w-full h-80 object-cover">
        <div class="space-y-4">
            <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
            <p class="text-gray-600">{{ $product->description }}</p>
            <p class="text-2xl font-semibold text-[#D32F2F]">₦{{ number_format($product->price, 2) }} / unit</p>
            <p class="text-sm {{ $product->inStock() ? 'text-green-600' : 'text-red-600' }}">
                {{ $product->inStock() ? 'In stock' : 'Out of stock' }}
            </p>

            <form action="{{ route('cart.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div>
                    <label class="text-sm font-semibold">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" class="mt-1 w-24 border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <x-primary-button>Add to cart</x-primary-button>
            </form>
        </div>
    </div>
</x-layouts.app>
