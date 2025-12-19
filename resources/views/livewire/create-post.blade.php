<div>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-pencil-square me-2"></i>Create Post
            </h5>
        </div>
        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form wire:submit.prevent="createPost">
                <!-- Text Content -->
                <div class="mb-3">
                    <label for="content" class="form-label">
                        What's on your mind?
                    </label>
                    <textarea 
                        class="form-control @error('content') is-invalid @enderror" 
                        id="content" 
                        wire:model="content" 
                        rows="6"
                        placeholder="Write something..."></textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ strlen($content) }}/1000 characters
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="d-grid">
                    <button 
                        type="submit" 
                        class="btn btn-primary"
                        wire:loading.attr="disabled"
                        wire:target="createPost">
                        <span wire:loading.remove wire:target="createPost">
                            <i class="bi bi-send me-2"></i>Post
                        </span>
                        <span wire:loading wire:target="createPost">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Posting...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>