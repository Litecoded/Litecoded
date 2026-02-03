<button {{ $attributes->merge(['class' => 'w-full inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#D32F2F] text-white font-semibold hover:bg-red-700 transition']) }}>
    {{ $slot }}
</button>
