@extends('layouts.app')

@section('title', 'Mi panel')

@section('content')
<div class="space-y-8">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900">
                Hola, {{ auth()->user()->name }} 
            </h1>
            <p class="text-gray-500 mt-1">
                Gestiona tus tickets y monitorea su estado en tiempo real.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('usuario.tickets.create') }}"
                class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow hover:bg-indigo-700 transition">
                + Nuevo ticket
            </a>

            <a href="{{ route('usuario.tickets.index') }}"
                class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition">
                Ver todos
            </a>
        </div>
    </div>

    {{-- CARD CONTENEDOR --}}
    <div class="bg-white rounded-xl shadow border border-gray-100">

        {{-- HEADER CARD --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800">
                Últimos tickets
            </h2>
        </div>

        {{-- TABLA --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">Número</th>
                        <th class="px-6 py-3 text-left">Descripción</th>
                        <th class="px-6 py-3 text-left">Estado</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($misTickets as $ticket)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- NUMERO --}}
                            <td class="px-6 py-4 font-mono text-xs text-gray-500">
                                #{{ $ticket->numero_reporte }}
                            </td>

                            {{-- DESCRIPCION --}}
                            <td class="px-6 py-4 text-gray-800">
                                {{ \Illuminate\Support\Str::limit($ticket->descripcion_corta, 60) }}
                            </td>

                            {{-- ESTADO --}}
                            <td class="px-6 py-4">
                                @php
                                    $status = str_replace('_', ' ', $ticket->status);

                                    $colors = [
                                        'abierto' => 'bg-blue-100 text-blue-700',
                                        'en proceso' => 'bg-yellow-100 text-yellow-700',
                                        'cerrado' => 'bg-green-100 text-green-700',
                                    ];
                                @endphp

                                <span class="px-3 py-1 text-xs font-medium rounded-full 
                                    {{ $colors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-gray-400">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-lg">📭</span>
                                    <p>No tienes tickets aún</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection