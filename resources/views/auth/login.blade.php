<x-app-layout>
    <div class="max-w-md mx-auto py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6 sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 text-center">Login</h1>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="you@example.com"
                        class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    />
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Min 8 characters"
                        class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    />
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white px-6 py-2 sm:py-3 rounded-lg hover:bg-blue-700 font-medium transition text-sm sm:text-base"
                >
                    Login
                </button>
            </form>

            <p class="text-center text-gray-600 text-sm mt-4">
                Don't have an account?
                <a wire:navigate href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">Register</a>
            </p>
        </div>

        <div class="mt-6 text-center text-gray-600 text-sm">
            <p><strong>Demo Login:</strong></p>
            <p>Email: test@example.com</p>
            <p>Password: password</p>
        </div>
    </div>
</x-app-layout>
