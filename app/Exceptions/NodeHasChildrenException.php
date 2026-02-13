<?php

namespace App\Exceptions;

use Exception;

/**
 * Excepción personalizada para cuando se intenta eliminar un nodo que tiene hijos.
 *
 * Esta excepción se lanza cuando se intenta eliminar un nodo del árbol
 * que todavía tiene nodos hijos asociados, violando la regla de negocio
 * que establece que solo se pueden eliminar nodos sin hijos.
 */
class NodeHasChildrenException extends Exception
{
    /**
     * Constructor de la excepción.
     *
     * @param string $message Mensaje de error
     * @param int $code Código de error HTTP (por defecto 409 Conflict)
     * @param \Throwable|null $previous Excepción anterior
     */
    public function __construct(
        string $message = 'El nodo no puede ser eliminado porque tiene nodos hijos.',
        int $code = 409,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Renderiza la excepción como una respuesta HTTP JSON.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function render()
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'error' => 'NODE_HAS_CHILDREN',
        ], $this->code);
    }
}
