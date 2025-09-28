<!DOCTYPE html>
<html lang="en">
    @include('frontend.partials.head')
    <body>
        @include('frontend.partials.navbar')
        <main>
            @yield('content')
        </main>
        @include('frontend.partials.footer')
        @include('frontend.partials.scripts')
        {{-- Tombol Back to Top bisa diletakkan di sini atau di footer --}}
        <a href="#" class="btn btn-primary border-2 border-white rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>
    </body>
</html>