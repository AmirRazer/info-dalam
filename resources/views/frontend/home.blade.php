@extends('frontend.layouts.app')

@section('content')

    {{-- 1. Menampilkan bagian Features --}}
    @include('frontend.partials.features')

    {{-- 2. Menampilkan bagian Berita Utama (Dinamis dari database) --}}
    @include('frontend.partials.main-post')
    
    {{-- 3. Menampilkan bagian Banner --}}
    @include('frontend.partials.banner')
    
    {{-- 4. Menampilkan bagian Latest News Carousel --}}
    @include('frontend.partials.latest-news')

    {{-- 5. Menampilkan bagian Berita Populer per Kategori --}}
    @include('frontend.partials.popular-news')

@endsection