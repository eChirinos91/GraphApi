<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\NodeService;

/**
 * Seeder para poblar la tabla de nodos con datos de prueba.
 *
 * Crea una estructura de árbol con múltiples nodos raíz y sus descendientes.
 */
class NodeSeeder extends Seeder
{
    /**
     * Ejecuta el seeding de la base de datos.
     *
     * @return void
     */
    public function run(): void
    {
        $nodeService = app(NodeService::class);

        // Crear nodos raíz (sin padre)
        $node1 = $nodeService->createNode(null, 'en'); // ID: 1, title: "one"
        $node2 = $nodeService->createNode(null, 'en'); // ID: 2, title: "two"
        $node3 = $nodeService->createNode(null, 'en'); // ID: 3, title: "three"

        // Crear hijos del nodo 1
        $node4 = $nodeService->createNode($node1->id, 'en'); // ID: 4, title: "four", parent: 1
        $node5 = $nodeService->createNode($node1->id, 'en'); // ID: 5, title: "five", parent: 1

        // Crear hijos del nodo 2
        $node6 = $nodeService->createNode($node2->id, 'en'); // ID: 6, title: "six", parent: 2
        $node7 = $nodeService->createNode($node2->id, 'en'); // ID: 7, title: "seven", parent: 2
        $node8 = $nodeService->createNode($node2->id, 'en'); // ID: 8, title: "eight", parent: 2

        // Crear nietos (hijos del nodo 4)
        $node9 = $nodeService->createNode($node4->id, 'en');  // ID: 9, title: "nine", parent: 4
        $node10 = $nodeService->createNode($node4->id, 'en'); // ID: 10, title: "ten", parent: 4

        // Crear bisnietos (hijos del nodo 9)
        $node11 = $nodeService->createNode($node9->id, 'en'); // ID: 11, title: "eleven", parent: 9
        $node12 = $nodeService->createNode($node9->id, 'en'); // ID: 12, title: "twelve", parent: 9

        // Crear más hijos del nodo 6
        $node13 = $nodeService->createNode($node6->id, 'en'); // ID: 13, title: "thirteen", parent: 6
        $node14 = $nodeService->createNode($node6->id, 'en'); // ID: 14, title: "fourteen", parent: 6

        // Crear un nodo hijo del nodo 3
        $node15 = $nodeService->createNode($node3->id, 'en'); // ID: 15, title: "fifteen", parent: 3

        $this->command->info('✓ Se han creado 15 nodos de prueba exitosamente.');
        $this->command->info('  - 3 nodos raíz (1, 2, 3)');
        $this->command->info('  - Estructura jerárquica con hasta 4 niveles de profundidad');
    }
}
