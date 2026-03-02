<x-app-layout>
    <div class="max-w-md mx-auto py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6 sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1 sm:mb-2 text-center">Join Your Neighborhood</h1>
            <p class="text-center text-gray-600 text-xs sm:text-sm mb-6">Enter your address to get started</p>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-3 sm:space-y-4">
                @csrf

                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="John Doe"
                        class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    />
                </div>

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
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Your Address</label>
                    <input
                        type="text"
                        id="addressInput"
                        name="address"
                        value="{{ old('address') }}"
                        required
                        placeholder="e.g., 123 Main St"
                        class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    />
                    <p class="text-xs text-gray-500 mt-1">We'll use this to assign you</p>

                    <!-- Suggestions -->
                    <div id="suggestions" class="mt-2 space-y-2"></div>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Your Neighborhood</label>
                    <div id="neighborhoodOptions" class="space-y-2">
                        <select
                            name="neighborhood_id"
                            id="neighborhoodSelect"
                            required
                            class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">Select or enter address above...</option>
                            @php
                                $neighborhoods = \App\Models\Neighborhood::orderBy('name')->get();
                            @endphp
                            @foreach($neighborhoods as $neighborhood)
                                <option value="{{ $neighborhood->id }}" {{ old('neighborhood_id') == $neighborhood->id ? 'selected' : '' }}>
                                    {{ $neighborhood->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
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

                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        placeholder="Confirm password"
                        class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    />
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white px-6 py-2 sm:py-3 rounded-lg hover:bg-blue-700 font-medium transition text-sm sm:text-base"
                >
                    Join Community
                </button>
            </form>

            <p class="text-center text-gray-600 text-xs sm:text-sm mt-4">
                Already have an account?
                <a wire:navigate href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Login</a>
            </p>
        </div>

        <div class="mt-6 text-center text-gray-600 text-xs">
            <p><strong>Demo Login:</strong></p>
            <p>Email: test@example.com</p>
            <p>Password: password</p>
        </div>
    </div>

    <script>
        const addressInput = document.getElementById('addressInput');
        const suggestionsDiv = document.getElementById('suggestions');
        const neighborhoodSelect = document.getElementById('neighborhoodSelect');

        addressInput.addEventListener('input', function() {
            const address = this.value.trim();

            if (address.length < 3) {
                suggestionsDiv.innerHTML = '';
                return;
            }

            // Debounce API call
            clearTimeout(window.suggestTimeout);
            window.suggestTimeout = setTimeout(() => {
                fetch('/api/neighborhoods/suggest', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ address: address })
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.suggestions || data.suggestions.length === 0) {
                        suggestionsDiv.innerHTML = '<p class="text-sm text-gray-500">No matches found. Select manually below.</p>';
                        return;
                    }

                    suggestionsDiv.innerHTML = data.suggestions.map(s =>
                        `<button type="button" class="w-full text-left px-3 py-2 bg-blue-50 hover:bg-blue-100 text-blue-900 rounded border border-blue-200 text-sm" onclick="selectNeighborhood(${s.id}, '${s.name}')">
                            ✓ Auto-assigned: <strong>${s.name}</strong>
                        </button>`
                    ).join('');
                });
            }, 300);
        });

        function selectNeighborhood(id, name) {
            neighborhoodSelect.value = id;
            suggestionsDiv.innerHTML = `<p class="text-sm text-green-600">✓ Selected: <strong>${name}</strong></p>`;
        }
    </script>
</x-app-layout>
