<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kripik Balado Uni Yen | {{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/frontend/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frontend/navbar.css') }}">
    @stack('styles')
</head>

<body>
    <div class="container">
        @include('includes.frontend.navbar')
        <main class="w-full">
            @include('includes.frontend.bottom-nav')
            {{ $slot }}
        </main>
    </div>
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>

</html>
