<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TaskFlow</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-900 text-white">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        @include('partials.sidebar')

        <div class="flex-1 flex flex-col">

            {{-- Navbar --}}
            @include('layouts.navigation')

            {{-- Header --}}
            {{--@isset($header)
                <header class="bg-slate-800 border-b border-slate-700 p-6">
                    {{ $header }}
                </header>
            @endisset 
                --}}
            {{-- Main Content --}}
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        {{-- footer --}}
        @include('partials.footer')
        </div>
    </div>

</body>
</html>