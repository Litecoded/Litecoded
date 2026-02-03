<div class="bg-white border border-gray-200 rounded-xl p-4 flex flex-col gap-4 shadow-sm">
    <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-40 object-cover rounded-lg">
    <div class="flex-1">
        <h3 class="text-lg font-semibold">{{ $title }}</h3>
        <p class="text-sm text-gray-600">{{ $description }}</p>
    </div>
    <div class="flex items-center justify-between">
        <span class="font-bold text-[#D32F2F]">₦{{ number_format($price, 2) }}</span>
        <span class="text-xs {{ $inStock ? 'text-green-600' : 'text-red-600' }}">
            {{ $inStock ? 'In Stock' : 'Out of Stock' }}
        </span>
    </div>
    {{ $slot }}
</div>
