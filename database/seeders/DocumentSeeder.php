<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
            [
                'nombre' => 'ISO 27001',
                'version' => '2022',
                'categoria' => 'Seguridad',
                'precio' => 50,
                'descripcion' => 'Sistema de gestión de seguridad de la información.',
            ],
            [
                'nombre' => 'ISO 9001',
                'version' => '2015',
                'categoria' => 'Calidad',
                'precio' => 45,
                'descripcion' => 'Sistema de gestión de la calidad.',
            ],
            [
                'nombre' => 'ISO 14001',
                'version' => '2015',
                'categoria' => 'Ambiental',
                'precio' => 40,
                'descripcion' => 'Sistema de gestión ambiental.',
            ],
            [
                'nombre' => 'ISO 45001',
                'version' => '2018',
                'categoria' => 'Seguridad y Salud',
                'precio' => 40,
                'descripcion' => 'Sistema de gestión de seguridad y salud en el trabajo.',
            ],
        ];

        foreach ($docs as $d) {
            Document::updateOrCreate(
                ['nombre' => $d['nombre'], 'version' => $d['version']],
                array_merge($d, ['activo' => true])
            );
        }
    }
}
