<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Neighborhood;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

class PostList extends Component
{
    use WithPagination;

    #[Url]
    public $neighborhood = '';

    #[Url]
    public $type = '';

    #[Url]
    public $search = '';

    public function render()
    {
        $query = Post::with(['user', 'neighborhood'])
            ->withCount(['comments', 'reactions'])
            ->latest();

        if ($this->neighborhood) {
            $query->where('neighborhood_id', $this->neighborhood);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('content', 'like', '%' . $this->search . '%');
        }

        return view('livewire.post-list', [
            'posts' => $query->paginate(10),
            'neighborhoods' => Neighborhood::orderBy('name')->get(),
            'types' => ['request' => 'Requests', 'announcement' => 'Announcements', 'offer' => 'Offers', 'directory' => 'Directory'],
        ]);
    }
}
