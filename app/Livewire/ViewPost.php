<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Comment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ViewPost extends Component
{
    public $postId;
    public $commentContent = '';

    protected $rules = [
        'commentContent' => 'required|string|min:1|max:1000',
    ];

    public function mount($id)
    {
        $this->postId = $id;
    }

    public function addComment()
    {
        $this->validate();

        if (!Auth::check()) {
            session()->flash('error', 'You must be logged in to comment.');
            return;
        }

        Comment::create([
            'post_id' => $this->postId,
            'user_id' => Auth::id(),
            'content' => $this->commentContent,
        ]);

        session()->flash('message', 'Comment added successfully!');
        $this->reset('commentContent');
        $this->dispatch('comment-added');
    }

    public function deleteComment($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        if ($comment->user_id === Auth::id() || Auth::user()->is_admin) {
            $comment->delete();
            session()->flash('message', 'Comment deleted successfully!');
        }
    }

    public function toggleResolved()
    {
        $post = Post::findOrFail($this->postId);

        if ($post->user_id !== Auth::id()) {
            session()->flash('error', 'Only the post author can mark as resolved.');
            return;
        }

        $post->update(['is_resolved' => !$post->is_resolved]);
        session()->flash('message', $post->is_resolved ? 'Post marked as resolved!' : 'Post marked as unresolved!');
    }

    public function render()
    {
        $post = Post::with('user', 'neighborhood', 'comments.user')
            ->findOrFail($this->postId);

        return view('livewire.view-post', [
            'post' => $post,
        ]);
    }
}
