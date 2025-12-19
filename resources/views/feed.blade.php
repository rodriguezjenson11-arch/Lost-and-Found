<x-app-layout>
    <x-slot name="header">
        <h2 class="font-weight-bold mb-0">
            <i class="bi bi-rss-fill me-2"></i>Post Feed
        </h2>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <!-- Sidebar - Create Post -->
            <div class="col-lg-3 col-md-4 mb-4 order-md-2">
                <div class="sticky-top" style="top: 20px;">
                    @livewire('create-post')
                </div>
            </div>

            <!-- Main Feed -->
            <div class="col-lg-6 col-md-8 mb-4 order-md-1">
                @livewire('post-feed')
            </div>
        </div>
    </div>
</x-app-layout>