<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#73d2e0">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <title>Pulau Angka</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @inertia
    </body>
</html>
