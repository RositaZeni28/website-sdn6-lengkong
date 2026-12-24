<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Website Resmi SD Negeri 6 Lengkong - Sekolah dasar unggulan yang berfokus pada pendidikan berkualitas, karakter, dan prestasi siswa.')">
    <title>@yield('title', 'SD Negeri 6 Lengkong')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Custom CSS (includes all styling, no Vite/build step required) --}}
    <link rel="stylesheet" href="{{ asset('css/homepage.css') }}">

    @stack('styles')
</head>
<body>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Scripts --}}
    <script src="{{ asset('js/homepage.js') }}"></script>
    @stack('scripts')
</body>
</html>
