<x-layouts.app title="Customers">
    <h1 class="text-2xl font-bold">Customers</h1>

    <div class="mt-6 space-y-4">
        @foreach($customers as $customer)
            <div class="border border-gray-200 rounded-xl p-4">
                <h2 class="font-semibold">{{ $customer->name }}</h2>
                <p class="text-sm text-gray-500">{{ $customer->email }}</p>
            </div>
        @endforeach
    </div>
</x-layouts.app>
