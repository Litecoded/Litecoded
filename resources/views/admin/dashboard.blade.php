<x-layouts.app title="Admin Dashboard">
    <h1 class="text-2xl font-bold">Dashboard</h1>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="border border-gray-200 rounded-xl p-4">
            <p class="text-sm text-gray-500">Total Orders</p>
            <p class="text-2xl font-bold">{{ $totalOrders }}</p>
        </div>
        <div class="border border-gray-200 rounded-xl p-4">
            <p class="text-sm text-gray-500">Total Revenue</p>
            <p class="text-2xl font-bold">₦{{ number_format($totalRevenue, 2) }}</p>
        </div>
        <div class="border border-gray-200 rounded-xl p-4">
            <p class="text-sm text-gray-500">Pending Orders</p>
            <p class="text-2xl font-bold">{{ $pendingOrders }}</p>
        </div>
        <div class="border border-gray-200 rounded-xl p-4">
            <p class="text-sm text-gray-500">Completed Orders</p>
            <p class="text-2xl font-bold">{{ $completedOrders }}</p>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg bg-[#D32F2F] text-white">Manage Products</a>
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-lg border border-[#D32F2F] text-[#D32F2F]">View Orders</a>
        <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600">Customers</a>
    </div>
</x-layouts.app>
