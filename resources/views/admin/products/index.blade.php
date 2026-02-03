<x-layouts.app title="Manage Products">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-lg bg-[#D32F2F] text-white">Add Product</a>
    </div>

    <div class="mt-6 space-y-4">
        @foreach($products as $product)
            <div class="border border-gray-200 rounded-xl p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h2 class="font-semibold">{{ $product->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $product->category->name }} · ₦{{ number_format($product->price, 2) }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.products.edit', $product) }}" class="text-sm text-[#D32F2F]">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.app>
