@extends('layouts.app')
@section('title', $ticket->numero_reporte)
@section('content')

{{-- Back + Actions --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <a href="{{ route('admin.tickets.index') }}"
        class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-800 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver al listado
    </a>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.tickets.edit', $ticket) }}"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Editar
        </a>
        <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST"
            onsubmit="return confirm('¿Eliminar este ticket?');">
            @csrf @method('DELETE')
            <button type="submit"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Eliminar
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ── LEFT COLUMN: Main info ── --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Header card --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-slate-800 to-slate-700 flex flex-wrap justify-between items-center gap-2">
                <div>
                    <p class="text-slate-400 text-xs font-medium uppercase tracking-wider">Ticket</p>
                    <h2 class="text-white font-bold text-lg font-mono">{{ $ticket->numero_reporte }}</h2>
                </div>
                @php
                    $statusStyles = [
                        'pendiente'  => 'bg-slate-500/30 text-slate-100 ring-slate-400/30',
                        'en_curso'   => 'bg-blue-500/30 text-blue-100 ring-blue-400/30',
                        'en_espera'  => 'bg-amber-500/30 text-amber-100 ring-amber-400/30',
                        'cancelada'  => 'bg-red-500/30 text-red-100 ring-red-400/30',
                        'finalizada' => 'bg-emerald-500/30 text-emerald-100 ring-emerald-400/30',
                    ];
                    $scls = $statusStyles[$ticket->status] ?? 'bg-slate-500/30 text-slate-100 ring-slate-400/30';
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ring-1 {{ $scls }} capitalize">
                    {{ str_replace('_', ' ', $ticket->status) }}
                </span>
            </div>

            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-0.5">Cliente</p>
                    <p class="font-semibold text-slate-800">{{ $ticket->cliente_nombre }}</p>
                    @if($ticket->cliente_email)
                        <p class="text-slate-500 text-xs">{{ $ticket->cliente_email }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-0.5">Departamento</p>
                    <p class="font-semibold text-slate-800">{{ $ticket->departamento }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-0.5">Categoría</p>
                    <p class="font-semibold text-slate-800 capitalize">{{ $ticket->categoria }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-0.5">Urgencia</p>
                    @php
                        $urgBadges = ['baja'=>'bg-emerald-50 text-emerald-700 ring-emerald-200','media'=>'bg-blue-50 text-blue-700 ring-blue-200','alta'=>'bg-amber-50 text-amber-700 ring-amber-200','critica'=>'bg-red-50 text-red-700 ring-red-200'];
                        $ucls = $urgBadges[$ticket->nivel_urgencia] ?? 'bg-slate-50 text-slate-600 ring-slate-200';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 {{ $ucls }} capitalize">
                        {{ $ticket->nivel_urgencia }}
                    </span>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-0.5">Técnico asignado</p>
                    <p class="font-semibold text-slate-800">{{ $ticket->tecnico_asignado ?? '—' }}</p>
                </div>
            </div>
        </div>

        {{-- Descripción --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-1">Resumen</p>
                <p class="font-semibold text-slate-800">{{ $ticket->descripcion_corta }}</p>
            </div>
            @if ($ticket->descripcion_detallada)
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-1">Detalle</p>
                <p class="text-slate-700 whitespace-pre-wrap leading-relaxed">{{ $ticket->descripcion_detallada }}</p>
            </div>
            @endif
            @if ($ticket->comentarios_tecnico)
            <div class="pt-3 border-t border-slate-100">
                <p class="text-xs text-slate-400 uppercase tracking-wider font-medium mb-1">Comentarios del técnico</p>
                <p class="text-slate-700 whitespace-pre-wrap leading-relaxed">{{ $ticket->comentarios_tecnico }}</p>
            </div>
            @endif
        </div>

        {{-- Adjuntos --}}
        @include('tickets.partials.attachments-section', ['ticket' => $ticket])

        {{-- IA --}}
        @include('tickets.partials.ai-analysis-section', ['ticket' => $ticket])
    </div>

    {{-- ── RIGHT COLUMN: Meta ── --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 text-sm space-y-4">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Fechas</p>
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <p class="text-slate-500 text-xs">Reporte</p>
                    <p class="font-medium text-slate-800 text-right">{{ $ticket->fecha_reporte?->format('d/m/Y H:i') ?? '—' }}</p>
                </div>
                <div class="flex justify-between items-start">
                    <p class="text-slate-500 text-xs">Promesa</p>
                    <p class="font-medium text-slate-800 text-right">{{ $ticket->fecha_promesa?->format('d/m/Y H:i') ?? '—' }}</p>
                </div>
                <div class="flex justify-between items-start">
                    <p class="text-slate-500 text-xs">Resolución</p>
                    <p class="font-medium text-slate-800 text-right">{{ $ticket->fecha_resolucion?->format('d/m/Y H:i') ?? '—' }}</p>
                </div>
            </div>
        </div>

        @if (in_array(auth()->user()->rol, ['admin','gerente']) && in_array($ticket->status, ['pendiente','en_curso']))
        <form action="{{ route('tickets.cerrar', $ticket) }}" method="POST"
            onsubmit="return confirm('¿Marcar como finalizado?');">
            @csrf @method('PATCH')
            <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Cerrar ticket
            </button>
        </form>
        @endif
    </div>
</div>
@endsection
