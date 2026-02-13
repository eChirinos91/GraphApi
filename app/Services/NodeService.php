<?php

namespace App\Services;

use App\Models\Node;
use App\Exceptions\NodeHasChildrenException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use NumberToWords\NumberToWords;

/**
 * Servicio para gestionar la lógica de negocio de los nodos.
 *
 * Este servicio encapsula toda la lógica relacionada con la creación,
 * listado, eliminación y manipulación de nodos en el árbol jerárquico.
 */
class NodeService
{
    /**
     * Instancia de NumberToWords para conversión de números a palabras.
     *
     * @var NumberToWords
     */
    private NumberToWords $numberToWords;

    /**
     * Constructor del servicio.
     */
    public function __construct()
    {
        $this->numberToWords = new NumberToWords();
    }

    /**
     * Crea un nuevo nodo en el árbol.
     *
     * El título se genera automáticamente a partir del ID en el idioma especificado.
     *
     * @param int|null $parentId ID del nodo padre (null para nodos raíz)
     * @param string $locale Código de idioma ISO 639-1 (por defecto 'en')
     * @return Node El nodo creado
     * @throws \Exception Si el nodo padre no existe
     */
    public function createNode(?int $parentId = null, string $locale = 'en'): Node
    {
        return DB::transaction(function () use ($parentId, $locale) {
            // Validar que el padre existe si se especifica
            if ($parentId !== null) {
                $parent = Node::find($parentId);
                if (!$parent) {
                    throw new \Exception('El nodo padre especificado no existe.');
                }
            }

            // Crear el nodo con título temporal
            $node = Node::create([
                'parent_id' => $parentId,
                'title' => 'temp', // Temporal, se actualizará después
            ]);

            // Actualizar el título con la representación textual del ID
            $node->title = $this->convertIdToTitle($node->id, $locale);
            $node->save();

            return $node->fresh();
        });
    }

    /**
     * Convierte un ID numérico a su representación textual en el idioma especificado.
     *
     * @param int $id El ID a convertir
     * @param string $locale Código de idioma ISO 639-1
     * @return string La representación textual del ID
     */
    public function convertIdToTitle(int $id, string $locale = 'en'): string
    {
        try {
            $transformer = $this->numberToWords->getNumberTransformer($locale);
            return $transformer->toWords($id);
        } catch (\Exception $e) {
            // Si el idioma no es soportado, usar inglés por defecto
            $transformer = $this->numberToWords->getNumberTransformer('en');
            return $transformer->toWords($id);
        }
    }

    /**
     * Obtiene todos los nodos raíz (sin padre).
     *
     * @return Collection
     */
    public function getRootNodes(): Collection
    {
        return Node::whereNull('parent_id')
                   ->orderBy('id')
                   ->get();
    }

    /**
     * Obtiene un nodo por su ID.
     *
     * @param int $id ID del nodo
     * @return Node|null
     */
    public function getNodeById(int $id): ?Node
    {
        return Node::find($id);
    }

    /**
     * Obtiene los hijos de un nodo con una profundidad específica.
     *
     * @param int $nodeId ID del nodo padre
     * @param int $depth Profundidad (1 = solo hijos directos, 2+ = incluir descendientes)
     * @return Collection
     */
    public function getNodeChildren(int $nodeId, int $depth = 1): Collection
    {
        $node = Node::find($nodeId);

        if (!$node) {
            return collect();
        }

        if ($depth === 1) {
            // Solo hijos directos
            return $node->children()->orderBy('id')->get();
        }

        // Cargar hijos con profundidad
        return $this->loadChildrenRecursively($node, $depth);
    }

    /**
     * Carga los hijos de un nodo recursivamente hasta la profundidad especificada.
     *
     * @param Node $node El nodo padre
     * @param int $depth Profundidad restante
     * @return Collection
     */
    private function loadChildrenRecursively(Node $node, int $depth): Collection
    {
        if ($depth <= 0) {
            return collect();
        }

        $children = $node->children()->orderBy('id')->get();

        if ($depth > 1) {
            foreach ($children as $child) {
                $child->setRelation('children', $this->loadChildrenRecursively($child, $depth - 1));
            }
        }

        return $children;
    }

    /**
     * Elimina un nodo del árbol.
     *
     * Solo permite eliminar nodos que no tienen hijos.
     *
     * @param int $id ID del nodo a eliminar
     * @return bool True si se eliminó correctamente
     * @throws NodeHasChildrenException Si el nodo tiene hijos
     * @throws \Exception Si el nodo no existe
     */
    public function deleteNode(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $node = Node::find($id);

            if (!$node) {
                throw new \Exception('El nodo especificado no existe.');
            }

            // Verificar que el nodo no tenga hijos
            if ($node->hasChildren()) {
                throw new NodeHasChildrenException(
                    'No se puede eliminar el nodo porque tiene nodos hijos. Elimine primero los nodos hijos.'
                );
            }

            return $node->delete();
        });
    }

    /**
     * Obtiene todos los nodos en formato plano (sin jerarquía).
     *
     * @return Collection
     */
    public function getAllNodes(): Collection
    {
        return Node::orderBy('id')->get();
    }

    /**
     * Obtiene la jerarquía completa del árbol desde un nodo específico.
     *
     * @param int $nodeId ID del nodo raíz de la jerarquía
     * @return Node|null
     */
    public function getNodeHierarchy(int $nodeId): ?Node
    {
        $node = Node::with('children')->find($nodeId);

        if ($node) {
            $this->loadAllChildren($node);
        }

        return $node;
    }

    /**
     * Carga todos los hijos de un nodo recursivamente.
     *
     * @param Node $node
     * @return void
     */
    private function loadAllChildren(Node $node): void
    {
        if ($node->children->isNotEmpty()) {
            foreach ($node->children as $child) {
                $child->load('children');
                $this->loadAllChildren($child);
            }
        }
    }
}
