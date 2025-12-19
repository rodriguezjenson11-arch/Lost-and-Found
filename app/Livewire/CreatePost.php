<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreatePost extends Component
{
    public $content = '';

    protected $rules = [
        'content' => 'required|string|min:1|max:1000',
    ];

    protected $messages = [
        'content.required' => 'Please write something.',
        'content.max' => 'Post is too long (max 1000 characters).',
    ];

    public function createPost()
    {
        $this->validate();

        // Create the post
        Post::create([
            'user_id' => Auth::id(),
            'content' => $this->content,
        ]);

        // Clear the form
        $this->reset('content');

        // Show success message
        session()->flash('success', 'Post created successfully!');

        // Tell the feed to refresh
        $this->dispatch('post-created');
    }

    public function render()
    {
        return view('livewire.create-post');
    }
}