<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'cemamut pos — Sistem Operasional Terpadu')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='18' fill='%23FF0055'/%3E%3Ccircle cx='18' cy='31' r='6.5' fill='none' stroke='white' stroke-width='5'/%3E%3Crect x='9.2' y='23' width='5' height='22' rx='2.5' fill='white'/%3E%3Ccircle cx='34' cy='31' r='6.5' fill='none' stroke='white' stroke-width='5'/%3E%3Cpath d='M54 25c-2-1.5-8-1.5-8.5 2-.5 3 4.5 3.5 5 4 .5.5 5.5 1 5 4-.5 3.5-6.5 3.5-8.5 2' fill='none' stroke='white' stroke-width='4.6' stroke-linecap='round'/%3E%3Cpath d='M16 45q10 5.5 21 0' fill='none' stroke='%23F5CA28' stroke-width='4' stroke-linecap='round'/%3E%3C/svg%3E">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F4F7FA] text-slate-800">
    @yield('content')
</body>
</html>
