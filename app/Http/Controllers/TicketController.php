<?php
// app/Http/Controllers/TicketController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesTicketAttachments;
use App\Models\Ticket;
use App\Services\TicketAnalyzeAI;           // ← agregar
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    use HandlesTicketAttachments;

    // ── index, show, updateStatus, destroy sin cambios ───────────────────

    public function store(Request $request, TicketAnalyzeAI $ai): JsonResponse
    {
        $validated = $request->validate(array_merge([
            'numero_reporte'       => 'required|string|max:20|unique:tickets',
            'cliente_nombre'       => 'required|string|max:100',
            'cliente_email'        => 'nullable|email|max:150',
            'departamento'         => 'required|string|max:100',
            'categoria'            => 'required|in:software,hardware,comunicaciones,plataformas,email,otro',
            'nivel_urgencia'       => 'required|in:baja,media,alta,critica',
            'descripcion_corta'    => 'required|string|max:255',
            'descripcion_detallada'=> 'nullable|string',
            'tecnico_asignado'     => 'nullable|string|max:100',
            'fecha_reporte'        => 'required|date',
            'fecha_promesa'        => 'nullable|date|after:fecha_reporte',
            'comentarios_tecnico'  => 'nullable|string',
            'status'               => 'nullable|in:pendiente,en_curso,en_espera,cancelada,finalizada',
        ], $this->attachmentValidationRules()));

        $validated['status'] = $validated['status'] ?? 'pendiente';

        $ticket = Ticket::create(collect($validated)->except(['attachments'])->all());

        // Procesa adjuntos y dispara análisis IA
        $attachments = $this->processUploadedAttachments($request, $ticket);
        $this->runAiOnAttachments($attachments, $ticket, $ai, $validated['descripcion_detallada'] ?? '');

        return response()->json([
            'success' => true,
            'message' => 'Ticket creado exitosamente.',
            'data'    => $ticket->load(['attachments', 'aiAnalysis']),
        ], 201);
    }

    public function update(Request $request, Ticket $ticket, TicketAnalyzeAI $ai): JsonResponse
    {
        $validated = $request->validate(array_merge([
            'cliente_nombre'       => 'sometimes|string|max:100',
            'cliente_email'        => 'sometimes|email|max:150',
            'departamento'         => 'sometimes|string|max:100',
            'categoria'            => 'sometimes|in:software,hardware,comunicaciones,plataformas,email,otro',
            'nivel_urgencia'       => 'sometimes|in:baja,media,alta,critica',
            'descripcion_corta'    => 'sometimes|string|max:255',
            'descripcion_detallada'=> 'sometimes|nullable|string',
            'tecnico_asignado'     => 'sometimes|nullable|string|max:100',
            'fecha_promesa'        => 'sometimes|nullable|date',
            'fecha_resolucion'     => 'sometimes|nullable|date',
            'comentarios_tecnico'  => 'sometimes|nullable|string',
            'status'               => 'sometimes|in:pendiente,en_curso,en_espera,cancelada,finalizada',
        ], $this->attachmentValidationRules()));

        $ticket->update(collect($validated)->except(['attachments'])->all());

        $attachments = $this->processUploadedAttachments($request, $ticket);
        $this->runAiOnAttachments($attachments, $ticket, $ai, $validated['descripcion_detallada'] ?? '');

        return response()->json([
            'success' => true,
            'message' => 'Ticket actualizado correctamente.',
            'data'    => $ticket->fresh()->load(['attachments', 'aiAnalysis']),
        ], 200);
    }

    // ── Helper privado: corre IA sobre los adjuntos nuevos ────────────────
    private function runAiOnAttachments(
        mixed $attachments,
        Ticket $ticket,
        TicketAnalyzeAI $ai,
        string $descripcion
    ): void {
        // Solo si processUploadedAttachments retorna la colección/array
        // Ajusta según lo que retorne tu Concern
        if (empty($attachments)) return;

        $attachmentList = is_iterable($attachments) ? $attachments : [$attachments];

        foreach ($attachmentList as $attachment) {
            // Asume que tu modelo TicketAttachment tiene campo 'file_path' o 'path'
            $path = $attachment->file_path ?? $attachment->path ?? null;
            if (!$path) continue;

            $aiData = $ai->analyze($path, $descripcion);

            // Guarda en tu modelo TicketAiAnalysis (ver migración abajo)
            $ticket->aiAnalysis()->updateOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'descripcion_tecnica' => $aiData['descripcion_tecnica'],
                    'texto_extraido'      => $aiData['texto_extraido'],
                    'categoria_sugerida'  => $aiData['categoria_sugerida'],
                    'causas_posibles'     => $aiData['causas_posibles'],
                    'resumen_ejecutivo'   => $aiData['resumen_ejecutivo'],
                ]
            );

            break; // Analiza solo el primer adjunto para ahorrar tokens
        }
    }
}