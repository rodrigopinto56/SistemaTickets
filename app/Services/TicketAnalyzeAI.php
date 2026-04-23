<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Storage;

class TicketAnalyzeAI
{
    /**
     * Analiza el adjunto del ticket y retorna todo de una sola llamada
     * (minimiza tokens al máximo)
     */
    public function analyze(string $filePath, string $ticketDescription = ''): array
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
        $isPdf = $extension === 'pdf';

        if ($isImage) {
            return $this->analyzeImage($filePath, $ticketDescription);
        }

        if ($isPdf) {
            return $this->analyzePdf($filePath, $ticketDescription);
        }

        return $this->defaultResponse();
    }

    // --- ANÁLISIS DE IMAGEN (GPT-4o Vision) ---
    private function analyzeImage(string $filePath, string $description): array
    {
        $imageData = base64_encode(Storage::disk('public')->get($filePath));
        $mimeType  = mime_content_type(Storage::disk('public')->path($filePath));

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o',   // necesario para visión
            'max_tokens' => 400,   // límite estricto para ahorrar tokens
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $this->systemPrompt(),
                ],
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url'    => "data:{$mimeType};base64,{$imageData}",
                                'detail' => 'low', // 'low' consume muchos menos tokens
                            ],
                        ],
                        [
                            'type' => 'text',
                            'text' => "Descripción del ticket: {$description}\n\nResponde SOLO el JSON.",
                        ],
                    ],
                ],
            ],
        ]);

        return $this->parseResponse($response->choices[0]->message->content);
    }

    // --- OCR / ANÁLISIS DE PDF (GPT-4o-mini, más barato) ---
    private function analyzePdf(string $filePath, string $description): array
    {
        // Extraemos texto del PDF con pdftotext (sin costo de IA)
        $absolutePath = Storage::disk('public')->path($filePath);
        $text = shell_exec("pdftotext " . escapeshellarg($absolutePath) . " -");

        // Truncamos para no desperdiciar tokens
        $text = mb_substr($text ?? 'No se pudo extraer texto.', 0, 1500);

        $response = OpenAI::chat()->create([
            'model'      => 'gpt-4o-mini', // barato para texto
            'max_tokens' => 350,
            'messages'   => [
                [
                    'role'    => 'system',
                    'content' => $this->systemPrompt(),
                ],
                [
                    'role'    => 'user',
                    'content' => "Descripción del ticket: {$description}\n\nTexto extraído del PDF:\n{$text}\n\nResponde SOLO el JSON.",
                ],
            ],
        ]);

        return $this->parseResponse($response->choices[0]->message->content);
    }

    // --- PROMPT DEL SISTEMA (compacto para ahorrar tokens) ---
    private function systemPrompt(): string
    {
        return <<<PROMPT
Eres un asistente de soporte técnico. Analiza el adjunto y responde ÚNICAMENTE con este JSON (sin markdown, sin texto extra):
{
  "executive_summary": "máximo 2 líneas para el técnico",
  "technical_description": "descripción técnica del problema detectado",
  "what_the_image_says": "qué muestra o contiene el archivo",
  "suggested_category": "una de: software, hardware, comunicaciones, plataformas, email, otro",
  "possible_causes": ["causa1", "causa2"],
  "ocr_text": "texto visible extraído (vacío si no aplica)",
  "confidence": 0.85,
  "needs_human_review": false
}
PROMPT;
    }

    private function parseResponse(string $raw): array
    {
        // Limpia posibles ```json ... ``` que el modelo agregue
        $clean = preg_replace('/```json|```/', '', $raw);

        $data = json_decode(trim($clean), true);

        return $data ?? $this->defaultResponse();
    }

    private function defaultResponse(): array
    {
        return [
            'executive_summary'     => 'No se pudo analizar el adjunto.',
            'technical_description' => '',
            'what_the_image_says'   => '',
            'suggested_category'    => 'otro',
            'possible_causes'       => [],
            'ocr_text'              => '',
            'confidence'            => 0,
            'needs_human_review'    => true,
        ];
    }
}