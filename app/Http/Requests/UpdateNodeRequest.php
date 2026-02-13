<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Request de validación para actualizar un nodo
 */
class UpdateNodeRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     * En este caso, permitimos todas las peticiones (sin autenticación por ahora).
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtiene las reglas de validación que aplican a la petición.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $nodeId = $this->route('node');

        return [
            // parent_id: opcional, debe existir en la tabla nodes si se proporciona
            // No puede ser el mismo nodo (evitar referencias circulares)
            'parent_id' => [
                'nullable',
                'integer',
                'exists:nodes,id',
                Rule::notIn([$nodeId]) // Un nodo no puede ser su propio padre
            ],
        ];
    }

    /**
     * Mensajes personalizados de validación en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'parent_id.integer' => 'El campo parent_id debe ser un número entero.',
            'parent_id.exists' => 'El nodo padre especificado no existe.',
            'parent_id.not_in' => 'Un nodo no puede ser su propio padre.',
        ];
    }

    /**
     * Maneja una validación fallida.
     * Retorna una respuesta JSON con los errores.
     *
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
