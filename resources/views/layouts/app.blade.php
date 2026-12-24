<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#3563e9">
    <title>@yield('title', 'Road To Graduation')</title>
    @include('partials.assets')
    <link rel="stylesheet" href="{{ asset('css/user-theme.css') }}">
    @stack('head')
</head>
<body class="rtg-user-body antialiased min-h-screen flex flex-col">
    @include('partials.header')
    <main class="rtg-user-main flex-grow">
        @yield('content')
    </main>
    @include('partials.footer')
    @stack('scripts')
</body>
</html>
