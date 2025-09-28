<div class="container-fluid latest-news py-5">
    <div class="container py-5">
        <h2 class="mb-4">Berita Terkini</h2>
        <div class="latest-news-carousel owl-carousel">
            
            @forelse ($carouselPosts as $post)
                <div class="latest-news-item">
                    <div class="bg-light rounded">
                        <div class="rounded-top overflow-hidden">
                            <a href="{{ route('posts.show', $post->slug) }}">
                                <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : asset('frontend/img/news-7.jpg') }}" class="img-zoomin img-fluid rounded-top w-100" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                            </a>
                        </div>
                        <div class="d-flex flex-column p-4">
                            <a href="{{ route('posts.show', $post->slug) }}" class="h4">{{ Str::limit($post->title, 50) }}</a>
                            <div class="d-flex justify-content-between">
                                <span class="small text-body"><i class="fas fa-user me-2"></i>{{ $post->user->name }}</span>
                                <small class="text-body d-block"><i class="fas fa-calendar-alt me-1"></i> {{ $post->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Bagian ini akan tampil jika tidak ada berita sama sekali --}}
                <div class="latest-news-item">
                    <p class="text-center p-4">Tidak ada berita terkini.</p>
                </div>
            @endforelse

        </div>
    </div>
</div>