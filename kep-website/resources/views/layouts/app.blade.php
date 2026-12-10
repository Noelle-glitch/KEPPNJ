<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="light dark">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script>
        // Auto-detect saved theme preference on page load
        document.addEventListener('DOMContentLoaded', function () {
            var saved = localStorage.getItem('theme');
            var root = document.documentElement;
            
            if (saved === 'dark') {
                root.setAttribute('data-theme', 'dark');
            } else if (saved === 'light') {
                root.removeAttribute('data-theme');
            } else {
                // Check prefers-color-scheme if no saved preference
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    root.setAttribute('data-theme', 'dark');
                }
                // Otherwise keep default (light/none)
            }
        });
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

    <script>
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-theme-toggle]');
            if (!btn) return;

            console.log('theme button clicked');

            var root = document.documentElement;
            var isDark = root.getAttribute('data-theme') === 'dark';

            if (isDark) {
                root.removeAttribute('data-theme');
                try { localStorage.setItem('theme', 'light'); } catch (err) { }
            } else {
                root.setAttribute('data-theme', 'dark');
                try { localStorage.setItem('theme', 'dark'); } catch (err) { }
            }
        });
    </script>
</body>

</html>