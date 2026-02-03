<x-layouts.app title="Admin Login">
    <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-xl p-6">
        <h1 class="text-2xl font-bold">Admin Login</h1>
        <form action="{{ route('admin.login.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="text-sm font-semibold">Email</label>
                <input type="email" name="email" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="text-sm font-semibold">Password</label>
                <input type="password" name="password" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <x-primary-button>Sign in</x-primary-button>
        </form>
    </div>
</x-layouts.app>
