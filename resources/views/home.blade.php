<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Nick Dillon · Software Developer</title>

        @php
            $description = 'Nick Dillon is a software developer building practical tools for real problems.';
        @endphp

        <meta name="description" content="{{ $description }}">
        <meta name="theme-color" content="#0f0f10">
        <link rel="canonical" href="{{ url('/') }}">

        <!-- Icons -->
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
        <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">

        <!-- Link previews -->
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="nickdillon.dev">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:title" content="Nick Dillon · Software Developer">
        <meta property="og:description" content="{{ $description }}">

        <meta property="og:image" content="{{ asset('og.png') }}?v={{ filemtime(public_path('og.png')) }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Nick Dillon — Building practical tools for real problems.">

        <meta property="og:image" content="{{ asset('og-square.png') }}?v={{ filemtime(public_path('og-square.png')) }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="1200">
        <meta property="og:image:alt" content="Nick Dillon — Building practical tools for real problems.">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ asset('og.png') }}?v={{ filemtime(public_path('og.png')) }}">
        <meta name="twitter:image:alt" content="Nick Dillon — Building practical tools for real problems.">
        <meta name="twitter:creator" content="@nickhdillon">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @fluxAppearance
        @livewireStyles
    </head>

    <body class="min-h-screen bg-page font-body text-ink leading-[1.55] antialiased">
        <div class="mx-auto w-full max-w-240 px-5 lg:px-0">
            <x-header />

            <x-intro />

            <x-experience />

            <x-projects />

            <x-contact />

            <x-footer />
        </div>

        <flux:toast />
        
        @fluxScripts
        @livewireScriptConfig
    </body>
</html>