<div class="space-y-4 sm:space-y-6">
    <!-- Header with Gradient -->
    <div class="bg-gradient-to-r from-green-500 to-blue-500 rounded-lg shadow-lg p-6 sm:p-8 text-white">
        <div class="mb-2">
            <h1 class="text-3xl sm:text-4xl font-bold mb-2">🏘️ {{ $neighborhoodName }}</h1>
            <p class="text-green-100 text-base sm:text-lg">Meet your neighbors and stay connected with your community</p>
        </div>

        <!-- Community Stats -->
        <div class="grid grid-cols-3 gap-4 mt-4 pt-4 border-t border-green-400">
            <div>
                <div class="text-2xl sm:text-3xl font-bold">{{ $members->total() }}</div>
                <div class="text-sm text-green-100">Neighbors</div>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-bold">{{ $totalPosts ?? 0 }}</div>
                <div class="text-sm text-green-100">Posts</div>
            </div>
            <div>
                <div class="text-2xl sm:text-3xl font-bold">{{ $totalComments ?? 0 }}</div>
                <div class="text-sm text-green-100">Comments</div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6">
        <h2 class="text-base sm:text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
            <span>🔍</span> Find Neighbors
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
            <!-- Search -->
            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Search neighbors</label>
                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="Name or email..."
                    class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
            </div>

            <!-- Sort -->
            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Sort by</label>
                <select
                    wire:model.live="sortBy"
                    class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="name">Name (A-Z)</option>
                    <option value="recent">Recent Joins</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Members Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @forelse($members as $member)
            <a wire:navigate href="{{ route('profile', $member->id) }}" class="bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden group cursor-pointer">
                <!-- Card Header with Avatar -->
                <div class="bg-gradient-to-r from-blue-50 to-green-50 p-4 sm:p-6 text-center">
                    <div class="w-20 sm:w-24 h-20 sm:h-24 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-3xl sm:text-4xl font-bold mx-auto mb-3 shadow-lg group-hover:scale-105 transition">
                        {{ substr($member->name, 0, 1) }}
                    </div>

                    <!-- Name -->
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-1 line-clamp-1">{{ $member->name }}</h3>

                    <!-- Address -->
                    @if($member->address)
                        <p class="text-xs sm:text-sm text-gray-600 truncate flex items-center justify-center gap-1">
                            <span>📍</span> {{ $member->address }}
                        </p>
                    @endif
                </div>

                <!-- Card Body -->
                <div class="p-4 sm:p-6 space-y-4">
                    <!-- Joined Date -->
                    <p class="text-xs sm:text-sm text-gray-500 flex items-center gap-2">
                        <span>📅</span> Joined {{ $member->created_at->format('M d, Y') }}
                    </p>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-3 gap-2">
                        <div class="bg-blue-50 rounded-lg p-2 sm:p-3 text-center hover:bg-blue-100 transition">
                            <div class="text-lg sm:text-xl font-bold text-blue-600">{{ $member->posts_count ?? 0 }}</div>
                            <div class="text-xs text-gray-600">📝 Posts</div>
                        </div>
                        <div class="bg-green-50 rounded-lg p-2 sm:p-3 text-center hover:bg-green-100 transition">
                            <div class="text-lg sm:text-xl font-bold text-green-600">{{ $member->comments_count ?? 0 }}</div>
                            <div class="text-xs text-gray-600">💬 Comments</div>
                        </div>
                        <div class="bg-purple-50 rounded-lg p-2 sm:p-3 text-center hover:bg-purple-100 transition">
                            <div class="text-lg sm:text-xl font-bold text-purple-600">{{ $member->reactions_count ?? 0 }}</div>
                            <div class="text-xs text-gray-600">👍 Helpful</div>
                        </div>
                    </div>

                    <!-- View Profile Button -->
                    <button class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-2 sm:py-2.5 rounded-lg font-medium text-sm sm:text-base transition flex items-center justify-center gap-2">
                        <span>👤</span> View Profile
                    </button>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-lg shadow p-8 sm:p-12 text-center">
                <div class="text-5xl mb-4">🔍</div>
                <p class="text-gray-600 text-base sm:text-lg font-medium">
                    @if($search)
                        No neighbors found matching "{{ $search }}"
                    @else
                        No neighbors in your community yet. Invite friends!
                    @endif
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($members->total() > 12)
        <div class="mt-4 sm:mt-6">
            {{ $members->links() }}
        </div>
    @endif
</div>
