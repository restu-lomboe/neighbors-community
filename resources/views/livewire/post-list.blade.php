<div class="space-y-4 sm:space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
            <!-- Search -->
            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Search</label>
                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="Search posts..."
                    class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
            </div>

            <!-- Neighborhood Filter -->
            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Neighborhood</label>
                <select
                    wire:model.live="neighborhood"
                    class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">All Neighborhoods</option>
                    @foreach($neighborhoods as $n)
                        <option value="{{ $n->id }}">{{ $n->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Type Filter -->
            <div>
                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">Type</label>
                <select
                    wire:model.live="type"
                    class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">All Types</option>
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Posts List -->
    <div class="space-y-4">
        @forelse($posts as $post)
            <a wire:navigate href="{{ route('posts.show', $post->id) }}" class="block bg-white rounded-lg shadow p-4 sm:p-6 hover:shadow-lg transition cursor-pointer">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex-grow">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900">{{ $post->title }}</h3>
                        <div class="flex gap-2 mt-2 flex-wrap items-center">
                            <span class="inline-block px-2 sm:px-3 py-1 text-xs sm:text-sm bg-blue-100 text-blue-800 rounded-full">
                                {{ ucfirst($post->type) }}
                            </span>
                            <span class="inline-block px-2 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 text-gray-800 rounded-full">
                                {{ $post->neighborhood->name }}
                            </span>
                            @if($post->is_resolved)
                                <span class="inline-block px-2 sm:px-3 py-1 text-xs sm:text-sm bg-green-100 text-green-800 rounded-full font-semibold">
                                    ✅ Resolved
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <p class="text-gray-600 text-xs sm:text-sm mb-3 line-clamp-2">{{ $post->content }}</p>

                <div class="flex items-center justify-between text-xs sm:text-sm text-gray-500">
                    <span class="truncate">By {{ $post->user->name }}</span>
                    <div class="flex items-center gap-2 sm:gap-4">
                        <span class="whitespace-nowrap">👍 {{ $post->reactions_count }}</span>
                        <span class="whitespace-nowrap">💬 {{ $post->comments_count }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="bg-white rounded-lg shadow p-4 sm:p-6 text-center text-gray-500">
                <p class="text-sm sm:text-base">No posts found. Be the first to post!</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 sm:mt-6">
        {{ $posts->links() }}
    </div>
</div>
