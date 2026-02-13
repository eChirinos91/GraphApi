<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\NodeService;
use Carbon\Carbon;

/**
 * Resource para transformar el modelo Node en una respuesta JSON.
 *
 * Este resource maneja la transformación de nodos incluyendo:
 * - Traducción del título según el idioma solicitado
 * - Conversión de zona horaria para created_at
 * - Inclusión recursiva de nodos hijos si existen
 */
class NodeResource extends JsonResource
{
    /**
     * Transforma el recurso en un array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Obtener el idioma del header Accept-Language (ISO 639-1)
        $locale = $this->getLocaleFromRequest($request);

        // Obtener la zona horaria del query parameter
        $timezone = $request->query('timezone', 'UTC');

        // Traducir el título al idioma solicitado
        $nodeService = app(NodeService::class);
        $translatedTitle = $nodeService->convertIdToTitle($this->id, $locale);

        return [
            'id' => $this->id,
            'parent' => $this->parent_id,
            'title' => $translatedTitle,
            'created_at' => $this->formatCreatedAt($timezone),

            // Incluir hijos si están cargados en la relación
            'children' => NodeResource::collection($this->whenLoaded('children')),
        ];
    }

    /**
     * Obtiene el código de idioma desde el header Accept-Language.
     *
     * @param Request $request
     * @return string Código de idioma ISO 639-1
     */
    private function getLocaleFromRequest(Request $request): string
    {
        $acceptLanguage = $request->header('Accept-Language', 'en');

        // Extraer el código de idioma principal (primeros 2 caracteres)
        // Ejemplo: "es-ES" -> "es", "en-US" -> "en"
        $locale = substr($acceptLanguage, 0, 2);

        return strtolower($locale);
    }

    /**
     * Formatea la fecha created_at en la zona horaria especificada.
     *
     * @param string $timezone Zona horaria destino
     * @return string Fecha formateada
     */
    private function formatCreatedAt(string $timezone): string
    {
        try {
            // Convertir la fecha a la zona horaria solicitada
            return Carbon::parse($this->created_at)
                        ->setTimezone($timezone)
                        ->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            // Si la zona horaria no es válida, retornar en UTC
            return Carbon::parse($this->created_at)
                        ->setTimezone('UTC')
                        ->format('Y-m-d H:i:s');
        }
    }
}
