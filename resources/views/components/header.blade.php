<header class="sticky top-0 bg-white shadow-sm z-50">
    <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-4">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-[#D32F2F]">QgasApp</a>
        <nav class="flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#D32F2F]">Home</a>
            <a href="{{ route('orders.history') }}" class="hover:text-[#D32F2F]">My Orders</a>
            <a href="{{ route('cart.index') }}" class="relative">
                <span class="sr-only">Cart</span>
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#D32F2F] text-white">🛒</span>
            </a>
        </nav>
    </div>
</header>
