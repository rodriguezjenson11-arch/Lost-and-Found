<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\On;

class PostFeed extends Component
{
    public $posts;

    public function mount()
    {
        $this->loadPosts();
    }

    #[On('post-created')]
    public function loadPosts()
    {
        $this->posts = Post::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function deletePost($postId)
    {
        $post = Post::find($postId);
        
        // Only allow user to delete their own posts
        if ($post && $post->user_id === auth()->id()) {
            $post->delete();
            $this->loadPosts(); // Refresh the list
            session()->flash('success', 'Post deleted successfully!');
        }
    }

    public function render()
    {
        return view('livewire.post-feed');
    }
}