<div class="space-y-4 sm:space-y-6">
    <!-- Profile Header with Gradient Background -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row gap-4 sm:gap-6 items-start">
            <!-- Avatar -->
            <div class="flex-shrink-0">
                <div class="w-24 sm:w-32 h-24 sm:h-32 bg-white rounded-full flex items-center justify-center text-blue-600 text-4xl sm:text-5xl font-bold shadow-lg">
                    {{ substr($user->name, 0, 1) }}
                </div>
            </div>

            <!-- Profile Info -->
            <div class="flex-grow text-white">
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-2xl sm:text-4xl font-bold">{{ $user->name }}</h1>
                    @if($isOwnProfile)
                        <span class="inline-block px-3 py-1 bg-white text-blue-600 text-xs sm:text-sm font-semibold rounded-full">
                            You
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 bg-blue-400 text-white text-xs sm:text-sm font-semibold rounded-full">
                            Neighbor
                        </span>
                    @endif
                </div>

                <!-- Contact Info -->
                <div class="space-y-2 text-blue-100 text-sm sm:text-base">
                    <p class="flex items-center gap-2">
                        <span class="text-lg">📧</span>
                        <span class="truncate">{{ $user->email }}</span>
                    </p>
                    @if($user->address)
                        <p class="flex items-center gap-2">
                            <span class="text-lg">📍</span>
                            <span class="truncate">{{ $user->address }}</span>
                        </p>
                    @endif
                    @if($user->neighborhood)
                        <p class="flex items-center gap-2">
                            <span class="text-lg">🏘️</span>
                            <a wire:navigate href="{{ route('neighbors') }}" class="text-white font-semibold hover:underline">
                                {{ $user->neighborhood->name }}
                            </a>
                        </p>
                    @endif
                </div>

                <!-- Joined Date -->
                <p class="text-blue-200 text-xs sm:text-sm mt-3 flex items-center gap-2">
                    <span>📅</span> Joined {{ $user->created_at->format('M d, Y') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
        <!-- Posts Stats -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6 text-center hover:shadow-lg transition">
            <div class="text-3xl sm:text-4xl font-bold text-blue-600 mb-2">{{ $postCount }}</div>
            <div class="text-sm text-gray-600 font-medium">{{ Str::plural('Post', $postCount) }}</div>
            <div class="text-2xl mt-2">📝</div>
        </div>

        <!-- Comments Stats -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6 text-center hover:shadow-lg transition">
            <div class="text-3xl sm:text-4xl font-bold text-green-600 mb-2">{{ $commentCount }}</div>
            <div class="text-sm text-gray-600 font-medium">{{ Str::plural('Comment', $commentCount) }}</div>
            <div class="text-2xl mt-2">💬</div>
        </div>

        <!-- Reactions Stats -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6 text-center hover:shadow-lg transition">
            <div class="text-3xl sm:text-4xl font-bold text-purple-600 mb-2">{{ $user->reactions_count ?? 0 }}</div>
            <div class="text-sm text-gray-600 font-medium">Helpful</div>
            <div class="text-2xl mt-2">👍</div>
        </div>
    </div>

    <!-- Recent Posts Section -->
    @if($postCount > 0)
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <h2 class="text-lg sm:text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span>📝</span> Recent Posts
            </h2>
            <div class="space-y-3">
                @foreach($user->posts()->latest()->limit(5)->get() as $post)
                    <a wire:navigate href="{{ route('posts.show', $post->id) }}" class="block border-l-4 border-blue-300 rounded-lg p-3 sm:p-4 hover:bg-blue-50 transition cursor-pointer">
                        <h3 class="font-semibold text-gray-900 text-sm sm:text-base line-clamp-1">
                            {{ $post->title }}
                        </h3>
                        <div class="flex items-center gap-2 mt-2 text-xs sm:text-sm text-gray-500 flex-wrap">
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                            <span class="text-gray-300">•</span>
                            <span class="inline-block px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs">
                                {{ ucfirst($post->type) }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Community Section -->
    <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-lg border border-gray-200 p-4 sm:p-6">
        <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 flex items-center gap-2">
            <span>🤝</span> Community Contributor
        </h3>
        <p class="text-sm sm:text-base text-gray-700 mb-4">
            @if($postCount > 0 || $commentCount > 0)
                {{ $user->name }} has been an active member of the community with {{ $postCount + $commentCount }} contributions.
            @else
                {{ $user->name }} is a new member of the community. Welcome! 👋
            @endif
        </p>
        @if(!$isOwnProfile)
            <a wire:navigate href="{{ route('neighbors') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                👫 Explore More Neighbors
            </a>
        @else
            <a wire:navigate href="{{ route('neighbors') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                👥 View My Neighborhood
            </a>
        @endif
    </div>
</div>
