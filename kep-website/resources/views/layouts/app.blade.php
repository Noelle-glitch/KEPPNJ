<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="light dark">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script>
        (function () {
            const root = document.documentElement;

            let savedTheme = null;

            try {
                savedTheme = localStorage.getItem('theme');
            } catch (error) {
                console.warn('LocalStorage tidak tersedia.');
            }

            const theme = savedTheme ||
                (window.matchMedia('(prefers-color-scheme: dark)').matches
                    ? 'dark'
                    : 'light');

            root.setAttribute('data-theme', theme);
        })();
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logopnj.png') }}">
    <title>@yield('title', 'Komite Etik Penelitian — Politeknik Negeri Jakarta')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>

<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>


    @include('partials.footer')

    @include('partials.chatbot')

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')

</body>

</html>