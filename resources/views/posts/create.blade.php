<x-app-layout>
    <div class="max-w-2xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="mb-6 hidden md:block">
            <a wire:navigate href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700">← Back</a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Create a New Post</h1>

            <livewire:create-post />
        </div>
    </div>
</x-app-layout>
