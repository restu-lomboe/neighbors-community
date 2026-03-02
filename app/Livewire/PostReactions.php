<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Reaction;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class PostReactions extends Component
{
    public $postId;
    public $reactionCount = 0;
    public $userHasReacted = false;

    public function mount($id)
    {
        $this->postId = $id;
        $this->updateReactionStatus();
    }

    public function toggleReaction()
    {
        if (!Auth::check()) {
            session()->flash('error', 'You must be logged in to react.');
            return;
        }

        $post = Post::findOrFail($this->postId);
        $existingReaction = Reaction::where('post_id', $this->postId)
            ->where('user_id', Auth::id())
            ->where('type', 'helpful')
            ->first();

        if ($existingReaction) {
            $existingReaction->delete();
        } else {
            Reaction::create([
                'post_id' => $this->postId,
                'user_id' => Auth::id(),
                'type' => 'helpful',
            ]);
        }

        $this->updateReactionStatus();
        $this->dispatch('reaction-toggled');
    }

    private function updateReactionStatus()
    {
        $this->reactionCount = Reaction::where('post_id', $this->postId)
            ->where('type', 'helpful')
            ->count();

        $this->userHasReacted = Auth::check() && Reaction::where('post_id', $this->postId)
            ->where('user_id', Auth::id())
            ->where('type', 'helpful')
            ->exists();
    }

    public function render()
    {
        return view('livewire.post-reactions');
    }
}
