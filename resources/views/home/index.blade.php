<x-layouts.app title="QgasApp | Home">
    <section class="grid gap-6 md:grid-cols-2 items-center">
        <div class="space-y-4">
            <span class="text-sm uppercase tracking-wide text-[#D32F2F] font-semibold">Single Vendor Gas Supply</span>
            <h1 class="text-3xl md:text-4xl font-bold">Order cooking gas and accessories from QgasApp in minutes.</h1>
            <p class="text-gray-600">Fast delivery, secure Paystack payments, and reliable stock updates for every cylinder size.</p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="#gas" class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-[#D32F2F] text-white font-semibold">Order Gas</a>
                <a href="#accessories" class="inline-flex items-center justify-center px-5 py-3 rounded-lg border border-[#D32F2F] text-[#D32F2F] font-semibold">Buy Accessories</a>
            </div>
        </div>
        <div class="bg-red-50 rounded-2xl p-8">
            <h2 class="text-xl font-semibold text-[#D32F2F]">Why QgasApp?</h2>
            <ul class="mt-4 space-y-3 text-sm text-gray-700">
                <li>✓ Verified single-vendor stock for accurate availability.</li>
                <li>✓ Secure Paystack payments and instant confirmations.</li>
                <li>✓ Manage orders, delivery details, and history in one place.</li>
            </ul>
        </div>
    </section>

    <section id="gas" class="mt-12">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold">Available Gas Products</h2>
            <span class="text-sm text-gray-500">Sizes: 3kg, 6kg, 12.5kg, 25kg, 50kg</span>
        </div>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(($gasCategory->products ?? []) as $product)
                <x-product-card
                    :title="$product->name"
                    :description="$product->description"
                    :price="$product->price"
                    :image="$product->image_path ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80'"
                    :in-stock="$product->inStock()"
                >
                    <a href="{{ route('products.show', $product) }}" class="text-sm text-[#D32F2F] font-semibold">View details</a>
                </x-product-card>
            @endforeach
        </div>
    </section>

    <section id="accessories" class="mt-12">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold">Gas Accessories</h2>
            <span class="text-sm text-gray-500">Cylinders, burners, regulators & hoses</span>
        </div>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(($accessoryCategory->products ?? []) as $product)
                <x-product-card
                    :title="$product->name"
                    :description="$product->description"
                    :price="$product->price"
                    :image="$product->image_path ?? 'https://images.unsplash.com/photo-1584263347416-85a696b4eda7?auto=format&fit=crop&w=600&q=80'"
                    :in-stock="$product->inStock()"
                >
                    <a href="{{ route('products.show', $product) }}" class="text-sm text-[#D32F2F] font-semibold">View details</a>
                </x-product-card>
            @endforeach
        </div>
    </section>
</x-layouts.app>
