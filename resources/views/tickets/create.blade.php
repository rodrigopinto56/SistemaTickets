@extends('layouts.app')
@section('title', 'Nuevo ticket')
@section('content')

<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Crear ticket</h2>
        <p class="text-sm text-slate-500 mt-0.5">Completa la información para registrar un nuevo ticket de soporte.</p>
    </div>

    <form action="{{ route('admin.tickets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-5">

            {{-- Sección: Identificación --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold">1</span>
                    Identificación
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">N° de reporte *</label>
                        <input type="text" name="numero_reporte" value="{{ old('numero_reporte') }}"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm font-mono"
                            placeholder="TKT-2026-0001" required>
                        @error('numero_reporte')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nombre del cliente *</label>
                        <input type="text" name="cliente_nombre" value="{{ old('cliente_nombre') }}"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                        @error('cliente_nombre')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email del cliente</label>
                        <input type="email" name="cliente_email" value="{{ old('cliente_email') }}"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        @error('cliente_email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Departamento *</label>
                        <input type="text" name="departamento" value="{{ old('departamento') }}"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                        @error('departamento')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Técnico asignado</label>
                        <input type="text" name="tecnico_asignado" value="{{ old('tecnico_asignado') }}"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                </div>
            </div>

            {{-- Sección: Clasificación --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold">2</span>
                    Clasificación
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Categoría *</label>
                        <select name="categoria" required
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">— Selecciona —</option>
                            @foreach (['software','hardware','comunicaciones','plataformas','email','otro'] as $cat)
                                <option value="{{ $cat }}" @selected(old('categoria') === $cat)>{{ ucfirst($cat) }}</option>
                            @endforeach
                        </select>
                        @error('categoria')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Urgencia *</label>
                        <select name="nivel_urgencia" required
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @foreach (['baja','media','alta','critica'] as $nivel)
                                <option value="{{ $nivel }}" @selected(old('nivel_urgencia','media') === $nivel)>{{ ucfirst($nivel) }}</option>
                            @endforeach
                        </select>
                        @error('nivel_urgencia')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Estado</label>
                        <select name="status"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @foreach (['pendiente','en_curso','en_espera','cancelada','finalizada'] as $st)
                                <option value="{{ $st }}" @selected(old('status','pendiente') === $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Fecha de reporte *</label>
                        <input type="datetime-local" name="fecha_reporte" value="{{ old('fecha_reporte', now()->format('Y-m-d\TH:i')) }}"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                        @error('fecha_reporte')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Fecha promesa</label>
                        <input type="datetime-local" name="fecha_promesa" value="{{ old('fecha_promesa') }}"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                </div>
            </div>

            {{-- Sección: Descripción --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold">3</span>
                    Descripción
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Descripción corta *</label>
                        <input type="text" name="descripcion_corta" value="{{ old('descripcion_corta') }}" maxlength="255"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                        @error('descripcion_corta')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Descripción detallada</label>
                        <textarea name="descripcion_detallada" rows="4"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">{{ old('descripcion_detallada') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Comentarios del técnico</label>
                        <textarea name="comentarios_tecnico" rows="2"
                            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">{{ old('comentarios_tecnico') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Sección: Adjuntos --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold">4</span>
                    Adjuntos
                    <span class="ml-auto text-xs font-normal text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">🤖 Se analizarán con IA</span>
                </h3>
                <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer hover:border-blue-400 hover:bg-blue-50/50 transition-colors">
                    <svg class="w-7 h-7 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <p class="text-sm text-slate-500">Haz clic para seleccionar archivos</p>
                    <p class="text-xs text-slate-400 mt-0.5">Imágenes, PDF, Word, Excel — máx. 10 MB c/u</p>
                    <input type="file" name="attachments[]" multiple class="hidden" accept="image/*,.pdf,.doc,.docx,.txt,.xls,.xlsx">
                </label>
                @error('attachments.*')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            {{-- Botones --}}
            <div class="flex gap-3 pb-4">
                <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Guardar ticket
                </button>
                <a href="{{ route('admin.tickets.index') }}"
                    class="inline-flex items-center px-5 py-2.5 border border-slate-300 text-sm font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                    Cancelar
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
