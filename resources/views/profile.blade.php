<x-app-layout>
    <div class="max-w-4xl mx-auto py-4 sm:py-6 px-4 sm:px-6 lg:px-8">
        @if($userId)
            <div class="mb-4 sm:mb-6 hidden md:block">
                <a wire:navigate href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm sm:text-base">← Back to Posts</a>
            </div>
        @endif

        <livewire:user-profile :id="$userId" />
    </div>
</x-app-layout>
