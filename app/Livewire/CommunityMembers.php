<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CommunityMembers extends Component
{
    public $search = '';
    public $sortBy = 'name'; // 'name' or 'recent'

    public function render()
    {
        if (!Auth::check() || !Auth::user()->neighborhood_id) {
            return view('livewire.community-members', [
                'members' => [],
                'neighborhoodName' => 'Not assigned',
                'totalPosts' => 0,
                'totalComments' => 0,
            ]);
        }

        $query = User::where('neighborhood_id', Auth::user()->neighborhood_id)
            ->where('id', '!=', Auth::id())
            ->with('neighborhood')
            ->withCount(['posts', 'comments', 'reactions']);

        // Search by name or email
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        // Sort
        if ($this->sortBy === 'recent') {
            $query->latest('created_at');
        } else {
            $query->orderBy('name');
        }

        // Calculate totals for the neighborhood
        $neighborhoodPostCount = \App\Models\Post::whereHas('user', function ($q) {
            $q->where('neighborhood_id', Auth::user()->neighborhood_id);
        })->count();

        $neighborhoodCommentCount = \App\Models\Comment::whereHas('user', function ($q) {
            $q->where('neighborhood_id', Auth::user()->neighborhood_id);
        })->count();

        return view('livewire.community-members', [
            'members' => $query->paginate(12),
            'neighborhoodName' => Auth::user()->neighborhood?->name ?? 'Unknown',
            'totalPosts' => $neighborhoodPostCount,
            'totalComments' => $neighborhoodCommentCount,
        ]);
    }
}
