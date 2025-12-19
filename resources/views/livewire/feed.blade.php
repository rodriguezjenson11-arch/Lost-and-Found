<div x-data="{ 
    init() {
        window.addEventListener('scroll', () => {
            if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 500) {
                @this.call('loadMore');
            }
        });
    }
}">
    <div class="posts-container">
        @forelse($posts as $post)
            <div class="card mb-4 shadow-sm border-0">
                <!-- Post Header -->
                <div class="card-header bg-white border-0 d-flex align-items-center py-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                        <i class="bi bi-person-fill text-primary fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $post['user']['name'] }}</h6>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            {{ \Carbon\Carbon::parse($post['created_at'])->diffForHumans() }}
                        </small>
                    </div>
                </div>

                <!-- Post Image -->
                <div class="post-image-container">
                    <img src="{{ Storage::url($post['image_path']) }}" 
                         class="card-img-top" 
                         alt="Post image"
                         style="width: 100%; height: 400px; object-fit: cover;">
                </div>

                <!-- Post Body -->
                <div class="card-body">
                    <p class="card-text mb-0">{{ $post['description'] }}</p>
                </div>

                <!-- Post Footer -->
                <div class="card-footer bg-white border-0 py-2">
                    <div class="d-flex justify-content-between text-muted small">
                        <span>
                            <i class="bi bi-geo-alt-fill"></i>
                            Lost & Found Item
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="text-muted mt-3">No posts yet. Be the first to post!</p>
            </div>
        @endforelse

        <!-- Loading Indicator -->
        @if($hasMore && count($posts) > 0)
            <div class="text-center py-4" wire:loading wire:target="loadMore">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Loading more posts...</p>
            </div>
        @endif

        @if(!$hasMore && count($posts) > 0)
            <div class="text-center py-4">
                <p class="text-muted">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    You've reached the end!
                </p>
            </div>
        @endif
    </div>
</div>