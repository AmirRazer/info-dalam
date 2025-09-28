<div class="container-fluid">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-7 col-xl-8 mt-0">
                <h2 class="mb-4">Berita Terbaru</h2>
                <div class="row g-4">
                    @forelse ($latestPosts as $post)
                        <div class="col-md-6">
                            <div class="position-relative overflow-hidden rounded mb-3">
                                <a href="{{ route('posts.show', $post->slug) }}">
                                    <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : asset('frontend/img/news-1.jpg') }}" class="img-fluid rounded img-zoomin w-100" alt="{{ $post->title }}" style="height: 250px; object-fit: cover;">
                                </a>
                            </div>
                            <a href="{{ route('posts.show', $post->slug) }}" class="h4 text-dark mb-0 link-hover">{{ Str::limit($post->title, 70) }}</a>
                            <div class="d-flex justify-content-between flex-wrap py-2">
                                <small class="text-dark"><i class="fa fa-user me-2"></i> {{ $post->user->name }}</small>
                                <small class="text-dark"><i class="fa fa-folder me-2"></i> {{ $post->category->name }}</small>
                                <small class="text-dark"><i class="fa fa-clock me-2"></i> {{ $post->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><p class="text-center">Belum ada berita.</p></div>
                    @endforelse
                    <div class="col-12">
                        {{ $latestPosts->links() }}
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-xl-4">
                <div class="bg-light rounded p-4 pt-0">
                    <h4 class="my-4">Berita Populer</h4>
                    {{-- TODO: Isi dengan loop berita populer --}}
                    <p>Sidebar untuk berita populer.</p>
                </div>
            </div>
        </div>
    </div>
</div>