<x-layouts.app title="Add Product">
    <h1 class="text-2xl font-bold">Add Product</h1>

    <form action="{{ route('admin.products.store') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="text-sm font-semibold">Category</label>
            <select name="category_id" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-semibold">Name</label>
            <input type="text" name="name" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm font-semibold">Description</label>
            <textarea name="description" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" rows="3"></textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="text-sm font-semibold">Price</label>
                <input type="number" name="price" step="0.01" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="text-sm font-semibold">Stock Quantity</label>
                <input type="number" name="stock_quantity" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
        </div>
        <div>
            <label class="text-sm font-semibold">Image URL</label>
            <input type="text" name="image_path" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <x-primary-button>Save Product</x-primary-button>
    </form>
</x-layouts.app>
