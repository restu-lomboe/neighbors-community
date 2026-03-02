<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Neighborhood;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreatePost extends Component
{
    public $title = '';
    public $content = '';
    public $type = 'announcement';
    public $neighborhood_id = '';
    public $category = '';

    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string|min:10',
        'type' => 'required|in:request,announcement,offer,directory',
        'neighborhood_id' => 'required|exists:neighborhoods,id',
        'category' => 'nullable|string|max:255',
    ];

    public function submit()
    {
        $this->validate();

        Post::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'content' => $this->content,
            'type' => $this->type,
            'neighborhood_id' => $this->neighborhood_id,
            'category' => $this->category,
        ]);

        session()->flash('message', 'Post created successfully!');
        $this->reset();
        return $this->redirect(route('home'));
    }

    public function render()
    {
        return view('livewire.create-post', [
            'neighborhoods' => Neighborhood::orderBy('name')->get(),
            'types' => ['request' => 'Need Help', 'announcement' => 'Announcement', 'offer' => 'Offering', 'directory' => 'Local Business'],
        ]);
    }
}
