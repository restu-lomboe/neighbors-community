<form wire:submit="submit" class="space-y-6">
    <!-- Title -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
        <input
            type="text"
            wire:model="title"
            placeholder="What's your post about?"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
        @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <!-- Type -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Post Type</label>
        <select
            wire:model="type"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >
            @foreach($types as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
        @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <!-- Neighborhood -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Neighborhood</label>
        <select
            wire:model="neighborhood_id"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >
            <option value="">Select a neighborhood</option>
            @foreach($neighborhoods as $n)
                <option value="{{ $n->id }}">{{ $n->name }}</option>
            @endforeach
        </select>
        @error('neighborhood_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <!-- Category -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Category (optional)</label>
        <input
            type="text"
            wire:model="category"
            placeholder="e.g., Tools, Babysitter, Lost Pet"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
        @error('category') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <!-- Content -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
        <textarea
            wire:model="content"
            placeholder="Tell us more details..."
            rows="6"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        ></textarea>
        @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <!-- Submit -->
    <button
        type="submit"
        class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium transition"
    >
        Create Post
    </button>
</form>
