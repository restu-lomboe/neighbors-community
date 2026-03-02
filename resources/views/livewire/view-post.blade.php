<div class="space-y-4 sm:space-y-6">
    <!-- Post -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6">
        <div class="mb-4">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ $post->title }}</h1>
            <div class="flex gap-2 mb-4 flex-wrap items-center">
                <span class="inline-block px-2 sm:px-3 py-1 text-xs sm:text-sm bg-blue-100 text-blue-800 rounded-full">
                    {{ ucfirst($post->type) }}
                </span>
                <span class="inline-block px-2 sm:px-3 py-1 text-xs sm:text-sm bg-gray-100 text-gray-800 rounded-full">
                    {{ $post->neighborhood->name }}
                </span>
                @if($post->category)
                    <span class="inline-block px-2 sm:px-3 py-1 text-xs sm:text-sm bg-purple-100 text-purple-800 rounded-full">
                        {{ $post->category }}
                    </span>
                @endif
                @if($post->is_resolved)
                    <span class="inline-block px-2 sm:px-3 py-1 text-xs sm:text-sm bg-green-100 text-green-800 rounded-full font-semibold">
                        ✅ Resolved
                    </span>
                @endif
            </div>
        </div>

        <p class="text-gray-600 mb-6 whitespace-pre-wrap text-sm sm:text-base">{{ $post->content }}</p>

        <div class="border-t pt-4 flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4">
            <div>
                <p class="text-xs sm:text-sm text-gray-500">
                    Posted by <strong>{{ $post->user->name }}</strong> on {{ $post->created_at->format('M d, Y') }}
                </p>
                <p class="text-xs sm:text-sm text-gray-500">{{ $post->created_at->format('H:i') }}</p>
            </div>
            <div class="flex gap-2 sm:gap-3 items-center flex-wrap sm:flex-nowrap">
                <livewire:post-reactions :id="$post->id" wire:key="reactions-{{ $post->id }}" />
                @auth
                    @if(Auth::id() === $post->user_id)
                        <button
                            wire:click="toggleResolved"
                            class="px-3 py-1 rounded-lg text-xs sm:text-sm font-medium transition whitespace-nowrap {{ $post->is_resolved ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                        >
                            {{ $post->is_resolved ? '✅ Resolved' : '⭕ Mark Resolved' }}
                        </button>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6">
        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-6">Comments ({{ $post->comments->count() }})</h2>

        <!-- Add Comment -->
        @auth
            <div class="mb-8 pb-8 border-b">
                <form wire:submit="addComment" class="space-y-4">
                    <textarea
                        wire:model="commentContent"
                        placeholder="Share your thoughts..."
                        rows="3"
                        class="w-full px-3 sm:px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    ></textarea>
                    @error('commentContent') <span class="text-red-500 text-xs sm:text-sm">{{ $message }}</span> @enderror

                    <button
                        type="submit"
                        class="w-full sm:w-auto bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-medium transition text-sm sm:text-base"
                    >
                        Post Comment
                    </button>
                </form>
            </div>
        @else
            <div class="mb-8 pb-8 border-b text-center">
                <p class="text-gray-600 mb-4 text-sm sm:text-base">
                    <a wire:navigate href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Log in</a> to add a comment.
                </p>
            </div>
        @endauth

        <!-- Comments List -->
        <div class="space-y-4">
            @forelse($post->comments->sortByDesc('created_at') as $comment)
                <div class="border-l-4 border-blue-300 pl-3 sm:pl-4 py-3">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-1 sm:gap-2 mb-2">
                        <strong class="text-gray-900 text-sm sm:text-base">{{ $comment->user->name }}</strong>
                        <span class="text-xs sm:text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-700 mb-2 text-sm">{{ $comment->content }}</p>

                    @auth
                        @if($comment->user_id === Auth::id())
                            <button
                                wire:click="deleteComment({{ $comment->id }})"
                                class="text-red-500 text-xs sm:text-sm hover:text-red-700 font-medium"
                                onclick="return confirm('Are you sure?')"
                            >
                                Delete
                            </button>
                        @endif
                    @endauth
                </div>
            @empty
                <p class="text-gray-500 text-center py-8">No comments yet. Be the first to comment!</p>
            @endforelse
        </div>
    </div>
</div>
