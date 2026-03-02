<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class UserProfile extends Component
{
    public $userId;
    public $user;

    public function mount($id = null)
    {
        // If no ID provided, show current user's profile
        $this->userId = $id ?? Auth::id();
        $this->user = User::with(['neighborhood', 'posts', 'comments'])
            ->withCount(['posts', 'comments', 'reactions'])
            ->findOrFail($this->userId);
    }

    public function render()
    {
        return view('livewire.user-profile', [
            'user' => $this->user,
            'postCount' => $this->user->posts_count,
            'commentCount' => $this->user->comments_count,
            'isOwnProfile' => Auth::id() === $this->userId,
        ]);
    }
}
