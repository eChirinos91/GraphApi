<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar las migraciones.
     * Crea la tabla 'nodes' con los campos necesarios para el árbol de nodos.
     */
    public function up(): void
    {
        Schema::create('nodes', function (Blueprint $table) {
            $table->id();

            // Campo parent_id para la relación jerárquica (puede ser nulo para nodos raíz)
            $table->unsignedBigInteger('parent_id')->nullable();

            // Título del nodo (representación textual del id)
            $table->string('title', 100);

            // Timestamps (created_at y updated_at)
            $table->timestamps();

            // Índice para mejorar las consultas por parent_id
            $table->index('parent_id');

            // Foreign key para mantener integridad referencial
            // onDelete cascade: al eliminar un padre, se eliminan los hijos (aunque el negocio no lo permite)
            $table->foreign('parent_id')
                  ->references('id')
                  ->on('nodes')
                  ->onDelete('restrict'); // Restrict previene eliminar nodos con hijos
        });
    }

    /**
     * Revertir las migraciones.
     * Elimina la tabla 'nodes'.
     */
    public function down(): void
    {
        Schema::dropIfExists('nodes');
    }
};
