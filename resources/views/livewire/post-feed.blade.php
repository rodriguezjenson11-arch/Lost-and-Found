<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="posts-container">
        @forelse($posts as $post)
            <div class="card mb-3 shadow-sm border-0">
                <!-- Post Header -->
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                            <i class="bi bi-person-fill text-primary fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $post->user->name }}</h6>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ $post->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>

                    <!-- Delete Button (only for post owner) -->
                    @if($post->user_id === auth()->id())
                        <button 
                            wire:click="deletePost({{ $post->id }})"
                            wire:confirm="Are you sure you want to delete this post?"
                            class="btn btn-sm btn-outline-danger"
                            title="Delete Post">
                            <i class="bi bi-trash"></i>
                        </button>
                    @endif
                </div>

                <!-- Post Content -->
                <div class="card-body">
                    <p class="card-text mb-0" style="white-space: pre-wrap;">{{ $post->content }}</p>
                </div>

                <!-- Post Footer -->
                <div class="card-footer bg-white border-0 py-2">
                    <small class="text-muted">
                        <i class="bi bi-chat-dots me-1"></i>
                        Post #{{ $post->id }}
                    </small>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">No posts yet. Create the first one!</p>
            </div>
        @endforelse
    </div>
</div>