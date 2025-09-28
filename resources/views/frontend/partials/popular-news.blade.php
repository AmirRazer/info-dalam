<div class="container-fluid populer-news py-5">
    <div class="container py-5">
        <div class="tab-class mb-4">
            <div class="row g-4">
                <div class="col-lg-8 col-xl-9">
                    <div class="d-flex justify-content-between border-bottom mb-4">
                        <h1 class="mb-4">What’s New</h1>
                        {{-- Tab Kategori --}}
                        <ul class="nav nav-pills d-inline-flex text-center">
                            {{-- TODO: Loop kategori dari database di sini --}}
                            <li class="nav-item mb-3"><a class="d-flex py-2 bg-light rounded-pill active me-2" data-bs-toggle="pill" href="#tab-1"><span class="text-dark" style="width: 100px;">Sports</span></a></li>
                            <li class="nav-item mb-3"><a class="d-flex py-2 bg-light rounded-pill me-2" data-bs-toggle="pill" href="#tab-2"><span class="text-dark" style="width: 100px;">Magazine</span></a></li>
                        </ul>
                    </div>
                    {{-- Konten Tab --}}
                    <div class="tab-content mb-4">
                        <div id="tab-1" class="tab-pane fade show p-0 active">
                            {{-- TODO: Loop berita berdasarkan kategori Sports --}}
                            <p>Konten untuk tab Sports.</p>
                        </div>
                        <div id="tab-2" class="tab-pane fade show p-0">
                            {{-- TODO: Loop berita berdasarkan kategori Magazine --}}
                            <p>Konten untuk tab Magazine.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-xl-3">
                    <div class="row g-4">
                        {{-- TODO: Sidebar Trending Tags, dll --}}
                        <p>Sidebar untuk Tags.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>