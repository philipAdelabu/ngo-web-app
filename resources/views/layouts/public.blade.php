<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cilknature — Mentorship & Education')</title>
    <meta name="description" content="@yield('description', 'Cilknature Initiative connects first-generation, low-income, and refugee students with dedicated mentors who guide them into meaningful careers.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="font-sans text-gray-800 antialiased bg-white overflow-x-hidden">

<x-public.navbar />

<main>
    @yield('content')
</main>

<x-public.footer />

</body>
</html>