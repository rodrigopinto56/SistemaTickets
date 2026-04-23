<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_ai_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->text('descripcion_tecnica')->nullable();
            $table->text('texto_extraido')->nullable();
            $table->string('categoria_sugerida')->nullable();
            $table->json('causas_posibles')->nullable();
            $table->text('resumen_ejecutivo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_ai_analyses');
    }
};
