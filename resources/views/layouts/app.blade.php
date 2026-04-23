<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SoporteDesk')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-soft-bg text-gray-800">

<div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-dark-bg text-white flex flex-col justify-between">

        {{-- LOGO --}}
        <div class="p-6 border-b border-dark-border">
            <h1 class="text-xl font-semibold tracking-wide">
                🛠 SoporteDesk
            </h1>
            <p class="text-xs text-gray-400 mt-1">
                Sistema de Tickets
            </p>
        </div>

        {{-- NAV --}}
        <nav class="flex-1 p-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-dark-card transition">
                📊 <span>Dashboard</span>
            </a>

            <a href="{{ route('usuario.tickets.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-dark-card transition">
                🎫 <span>Mis Tickets</span>
            </a>

            <a href="{{ route('usuario.tickets.create') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-dark-card transition">
                ➕ <span>Nuevo Ticket</span>
            </a>

        </nav>

        {{-- USER --}}
        <div class="p-4 border-t border-dark-border">
            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-gray-400">
                        Usuario
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-400 hover:text-red-300">
                        Salir
                    </button>
                </form>

            </div>
        </div>

    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col">

        {{-- HEADER --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">

            <h2 class="text-lg font-semibold text-gray-800">
                @yield('title', 'Panel')
            </h2>

            <div class="flex items-center gap-4">

                {{-- BOTON RAPIDO --}}
                <a href="{{ route('usuario.tickets.create') }}"
                   class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark transition shadow-soft">
                    + Ticket
                </a>

            </div>

        </header>

        {{-- CONTENT --}}
        <main class="flex-1 p-8">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>