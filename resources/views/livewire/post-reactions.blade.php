<div class="flex items-center gap-2">
    <button
        wire:click="toggleReaction"
        class="px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-medium transition {{ $userHasReacted ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
    >
        👍 <span class="hidden sm:inline">{{ $reactionCount > 0 ? $reactionCount : 'Helpful' }}</span><span class="sm:hidden">{{ $reactionCount > 0 ? $reactionCount : '?' }}</span>
    </button>
</div>
