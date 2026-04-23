@extends('layouts.app')
@section('title', 'Tickets')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Tickets de soporte</h2>
        <p class="text-sm text-slate-500 mt-0.5">{{ $tickets->count() }} ticket{{ $tickets->count() !== 1 ? 's' : '' }} en total</p>
    </div>
    <a href="{{ route('admin.tickets.create') }}"
        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 shadow-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nuevo ticket
    </a>
</div>

@if ($tickets->isEmpty())
    <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
        <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        <p class="text-slate-500 text-sm">No hay tickets registrados.</p>
        <a href="{{ route('admin.tickets.create') }}" class="mt-3 inline-block text-sm font-medium text-blue-600 hover:text-blue-700">Crear el primero →</a>
    </div>
@else
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead>
                    <tr class="bg-slate-50 text-left">
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider"># Reporte</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Cliente</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden md:table-cell">Depto.</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Categoría</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Urgencia</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Técnico</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($tickets as $ticket)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">{{ $ticket->numero_reporte }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-800">{{ $ticket->cliente_nombre }}</p>
                            <p class="text-xs text-slate-400">{{ $ticket->cliente_email ?? '' }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-600 hidden md:table-cell">{{ $ticket->departamento }}</td>
                        <td class="px-4 py-3 capitalize text-slate-600 hidden lg:table-cell">{{ $ticket->categoria }}</td>
                        <td class="px-4 py-3">
                            @php
                                $badges = [
                                    'baja'    => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                    'media'   => 'bg-blue-50 text-blue-700 ring-blue-200',
                                    'alta'    => 'bg-amber-50 text-amber-700 ring-amber-200',
                                    'critica' => 'bg-red-50 text-red-700 ring-red-200',
                                ];
                                $cls = $badges[$ticket->nivel_urgencia] ?? 'bg-slate-50 text-slate-600 ring-slate-200';
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ring-1 {{ $cls }} capitalize">
                                {{ $ticket->nivel_urgencia }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusBadges = [
                                    'pendiente'  => 'bg-slate-100 text-slate-600',
                                    'en_curso'   => 'bg-blue-100 text-blue-700',
                                    'en_espera'  => 'bg-amber-100 text-amber-700',
                                    'cancelada'  => 'bg-red-100 text-red-700',
                                    'finalizada' => 'bg-emerald-100 text-emerald-700',
                                ];
                                $scls = $statusBadges[$ticket->status] ?? 'bg-slate-100 text-slate-600';
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $scls }} capitalize">
                                {{ str_replace('_', ' ', $ticket->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-500 hidden lg:table-cell">{{ $ticket->tecnico_asignado ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.tickets.show', $ticket) }}"
                                    class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Ver">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('admin.tickets.edit', $ticket) }}"
                                    class="p-1.5 rounded-md text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                @if (in_array(auth()->user()->rol, ['admin','gerente']) && in_array($ticket->status, ['pendiente','en_curso']))
                                <form action="{{ route('tickets.cerrar', $ticket) }}" method="POST" class="inline"
                                    onsubmit="return confirm('¿Cerrar este ticket?');">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-1.5 rounded-md text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="Cerrar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST" class="inline"
                                    onsubmit="return confirm('¿Eliminar este ticket?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Eliminar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
