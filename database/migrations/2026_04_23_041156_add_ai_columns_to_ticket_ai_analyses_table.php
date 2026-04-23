<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('ticket_ai_analyses', function (Blueprint $table) {
        // Elimina columnas viejas si existen
        $columns = Schema::getColumnListing('ticket_ai_analyses');
        
        if (in_array('descripcion_tecnica', $columns)) $table->dropColumn('descripcion_tecnica');
        if (in_array('texto_extraido', $columns))      $table->dropColumn('texto_extraido');
        if (in_array('categoria_sugerida', $columns))  $table->dropColumn('categoria_sugerida');
        if (in_array('causas_posibles', $columns))     $table->dropColumn('causas_posibles');
        if (in_array('resumen_ejecutivo', $columns))   $table->dropColumn('resumen_ejecutivo');
        
        // Agrega columnas correctas si no existen
        if (!in_array('technical_description', $columns)) $table->text('technical_description')->nullable();
        if (!in_array('ocr_text', $columns))              $table->text('ocr_text')->nullable();
        if (!in_array('suggested_category', $columns))    $table->string('suggested_category')->nullable();
        if (!in_array('possible_causes', $columns))       $table->json('possible_causes')->nullable();
        if (!in_array('executive_summary', $columns))     $table->text('executive_summary')->nullable();
        if (!in_array('what_the_image_says', $columns))   $table->text('what_the_image_says')->nullable();
        if (!in_array('confidence', $columns))            $table->decimal('confidence', 5, 2)->nullable();
        if (!in_array('needs_human_review', $columns))    $table->boolean('needs_human_review')->default(false);
    });
}

public function down(): void
{
    Schema::table('ticket_ai_analyses', function (Blueprint $table) {
        $table->dropColumn([
            'technical_description', 'ocr_text', 'suggested_category',
            'possible_causes', 'executive_summary', 'what_the_image_says',
            'confidence', 'needs_human_review',
        ]);
    });
}
};
