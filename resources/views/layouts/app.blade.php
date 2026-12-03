<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kedai Cap Tigabuaya – Warisan rasa tiga generasi dengan cita rasa autentik Indonesia. Nikmati nasi uduk, rendang, dan berbagai hidangan lezat kami.">
    <meta name="keywords" content="kedai makan, nasi uduk, rendang, masakan Indonesia, warung makan, pesan makanan">
    <meta name="author" content="Kedai Cap Tigabuaya">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ filemtime(public_path('favicon.ico')) }}">

    <!-- Open Graph -->
    <meta property="og:title" content="Kedai Cap Tigabuaya – Kehangatan Rasa Dalam Setiap Suapan">
    <meta property="og:description" content="Warisan rasa tiga generasi dengan cita rasa autentik Indonesia.">
    <meta property="og:type" content="website">

    <title>@yield('title', 'Kedai Cap Tigabuaya – Kehangatan Rasa Dalam Setiap Suapan')</title>

    <!-- Typography: Plus Jakarta Sans & Playfair Display (Optimized weights & font-display:swap) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite([
        'resources/css/app.css',
        'resources/css/components/navbar.css',
        'resources/css/components/hero.css',
        'resources/css/components/sections.css',
        'resources/css/components/footer.css',
        'resources/css/components/cart.css',
        'resources/css/components/mobile.css',
        'resources/js/app.js',
    ])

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

    {{-- Floating Cart & Popup Drawer --}}
    @include('partials.cart-drawer')

    {{-- Custom Modals & Reminder Popup --}}
    @include('partials.custom-modals')

    @stack('scripts')
</body>
</html>
