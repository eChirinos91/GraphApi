<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Node
 *
 * Representa un nodo en la estructura de árbol jerárquico.
 * Un nodo puede tener un padre (parent) y múltiples hijos (children).
 * Los nodos sin padre (parent_id = null) son considerados nodos raíz.
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $title
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property-read Node|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection|Node[] $children
 */
class Node extends Model
{
    /**
     * Nombre de la tabla en la base de datos
     *
     * @var string
     */
    protected $table = 'nodes';

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parent_id',
        'title',
    ];

    /**
     * Los atributos que deben ser casteados a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'parent_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un nodo pertenece a un nodo padre (relación recursiva).
     *
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Node::class, 'parent_id');
    }

    /**
     * Relación: Un nodo puede tener múltiples nodos hijos (relación recursiva).
     *
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Node::class, 'parent_id');
    }

    /**
     * Verifica si el nodo es un nodo raíz (sin padre).
     *
     * @return bool
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Verifica si el nodo tiene hijos.
     *
     * @return bool
     */
    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    /**
     * Obtiene todos los descendientes del nodo recursivamente.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function descendants()
    {
        $descendants = collect();

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->descendants());
        }

        return $descendants;
    }
}
