<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }} | Chris Jefferies</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Ubuntu+Mono:wght@400;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">

        @vite(['resources/scss/utilities.css', 'resources/scss/styles.scss', 'resources/js/app.js'])
    </head>
    <body class="page">
        @include('partials.header')

        <main class="stage">
            <h1 class="frame page-title">{{ $title }}</h1>
        </main>
    </body>
</html>
