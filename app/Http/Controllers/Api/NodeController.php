<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNodeRequest;
use App\Http\Resources\NodeResource;
use App\Services\NodeService;
use App\Exceptions\NodeHasChildrenException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @OA\Info(
 *     title="Graph API - Gestión de Árbol de Nodos",
 *     version="1.0.0",
 *     description="API REST para gestionar un árbol jerárquico de nodos con soporte para traducción de títulos y zonas horarias",
 *     @OA\Contact(
 *         email="soporte@graphapi.com"
 *     )
 * )
 *
 * @OA\Server(
 *     url="https://graphapi.plugnova.info",
 *     description="Servidor de Producción"
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Servidor Local (Desarrollo)"
 * )
 *
 * @OA\Tag(
 *     name="Nodos",
 *     description="Endpoints para gestionar nodos del árbol"
 * )
 */
class NodeController extends Controller
{
    /**
     * Servicio de nodos
     */
    protected NodeService $nodeService;

    /**
     * Constructor del controlador
     */
    public function __construct(NodeService $nodeService)
    {
        $this->nodeService = $nodeService;
    }

    /**
     * @OA\Get(
     *     path="/api/nodes",
     *     operationId="getNodes",
     *     tags={"Nodos"},
     *     summary="Listar todos los nodos raíz",
     *     description="Obtiene todos los nodos que no tienen padre (nodos raíz)",
     *     @OA\Parameter(
     *         name="Accept-Language",
     *         in="header",
     *         description="Código de idioma ISO 639-1 (ej: es, en, fr)",
     *         required=false,
     *         @OA\Schema(type="string", example="es")
     *     ),
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="Zona horaria para el campo created_at (ej: America/New_York, Europe/Madrid)",
     *         required=false,
     *         @OA\Schema(type="string", example="America/New_York")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de nodos raíz obtenida exitosamente"
     *     )
     * )
     */
    public function index(): AnonymousResourceCollection
    {
        $nodes = $this->nodeService->getRootNodes();
        return NodeResource::collection($nodes);
    }

    /**
     * @OA\Post(
     *     path="/api/nodes",
     *     operationId="createNode",
     *     tags={"Nodos"},
     *     summary="Crear un nuevo nodo",
     *     description="Crea un nuevo nodo en el árbol. El título se genera automáticamente basado en el ID.",
     *     @OA\Parameter(
     *         name="Accept-Language",
     *         in="header",
     *         description="Código de idioma ISO 639-1 para el título (ej: es, en, fr)",
     *         required=false,
     *         @OA\Schema(type="string", example="es")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="parent_id", type="integer", nullable=true, example=1, description="ID del nodo padre (null para nodo raíz)")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Nodo creado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Error de validación",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Error de validación"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function store(StoreNodeRequest $request): JsonResponse
    {
        try {
            // Obtener el idioma del header Accept-Language
            $locale = $this->getLocaleFromRequest($request);

            // Crear el nodo
            $node = $this->nodeService->createNode(
                $request->input('parent_id'),
                $locale
            );

            return response()->json([
                'success' => true,
                'message' => 'Nodo creado exitosamente',
                'data' => new NodeResource($node)
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el nodo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/nodes/{id}",
     *     operationId="getNodeById",
     *     tags={"Nodos"},
     *     summary="Obtener un nodo por ID",
     *     description="Obtiene la información de un nodo específico por su ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del nodo",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="Accept-Language",
     *         in="header",
     *         description="Código de idioma ISO 639-1 (ej: es, en, fr)",
     *         required=false,
     *         @OA\Schema(type="string", example="es")
     *     ),
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="Zona horaria para el campo created_at",
     *         required=false,
     *         @OA\Schema(type="string", example="America/New_York")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Nodo encontrado"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Nodo no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Nodo no encontrado")
     *         )
     *     )
     * )
     */
    public function show(int $id): JsonResponse
    {
        $node = $this->nodeService->getNodeById($id);

        if (!$node) {
            return response()->json([
                'success' => false,
                'message' => 'Nodo no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new NodeResource($node)
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/nodes/{id}/children",
     *     operationId="getNodeChildren",
     *     tags={"Nodos"},
     *     summary="Listar hijos de un nodo",
     *     description="Obtiene los nodos hijos de un nodo específico con profundidad opcional",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del nodo padre",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="depth",
     *         in="query",
     *         description="Profundidad de la jerarquía (1 = solo hijos directos, >1 = incluir descendientes)",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="Accept-Language",
     *         in="header",
     *         description="Código de idioma ISO 639-1 (ej: es, en, fr)",
     *         required=false,
     *         @OA\Schema(type="string", example="es")
     *     ),
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="Zona horaria para el campo created_at",
     *         required=false,
     *         @OA\Schema(type="string", example="America/New_York")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de nodos hijos obtenida exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Nodo padre no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Nodo no encontrado")
     *         )
     *     )
     * )
     */
    public function children(Request $request, int $id): JsonResponse
    {
        // Verificar que el nodo padre existe
        $node = $this->nodeService->getNodeById($id);

        if (!$node) {
            return response()->json([
                'success' => false,
                'message' => 'Nodo no encontrado'
            ], 404);
        }

        // Obtener la profundidad del query parameter (por defecto 1)
        $depth = $request->query('depth', 1);
        $depth = max(1, (int) $depth); // Asegurar que sea al menos 1

        // Obtener los hijos con la profundidad especificada
        $children = $this->nodeService->getNodeChildren($id, $depth);

        return response()->json([
            'success' => true,
            'data' => NodeResource::collection($children)
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/nodes/{id}",
     *     operationId="deleteNode",
     *     tags={"Nodos"},
     *     summary="Eliminar un nodo",
     *     description="Elimina un nodo del árbol. Solo se pueden eliminar nodos que no tengan hijos.",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del nodo a eliminar",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Nodo eliminado exitosamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Nodo eliminado exitosamente")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Nodo no encontrado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Nodo no encontrado")
     *         )
     *     ),
     *     @OA\Response(
     *         response=409,
     *         description="El nodo tiene hijos y no puede ser eliminado",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="No se puede eliminar el nodo porque tiene nodos hijos"),
     *             @OA\Property(property="error", type="string", example="NODE_HAS_CHILDREN")
     *         )
     *     )
     * )
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->nodeService->deleteNode($id);

            return response()->json([
                'success' => true,
                'message' => 'Nodo eliminado exitosamente'
            ]);

        } catch (NodeHasChildrenException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => 'NODE_HAS_CHILDREN'
            ], 409);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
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
        $locale = substr($acceptLanguage, 0, 2);
        return strtolower($locale);
    }
}

/**
 * @OA\Schema(
 *     schema="Node",
 *     type="object",
 *     title="Nodo",
 *     description="Representación de un nodo en el árbol jerárquico",
 *     @OA\Property(property="id", type="integer", example=1, description="ID único del nodo"),
 *     @OA\Property(property="parent", type="integer", nullable=true, example=null, description="ID del nodo padre (null para nodos raíz)"),
 *     @OA\Property(property="title", type="string", example="one", description="Representación textual del ID en el idioma solicitado"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2022-10-21 00:00:00", description="Fecha y hora de creación en la zona horaria solicitada")
 * )
 */
