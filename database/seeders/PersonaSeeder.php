<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;

class PersonaSeeder extends Seeder
{
    public function run(): void
    {
        $personas = [
            [
                'nombre' => 'brayan andres hernandez ',
                'estudios' => 'ASI - Universidad Nacional de Colombia (2018-2023). Especialización en Desarrollo de Software - Universidad de los Andes (2026).'
            ],
            [
                'nombre' => 'MARIA LOAIZA',
                'estudios' => 'Ingenieria Electronica - Universidad del Valle (2017-2022).'
            ],
            [
                'nombre' => 'Carlos arturo garcia ',
                'estudios' => 'Tecnología en Sistemas - SENA (2019-2021). Ingeniería de Software - Universidad de Caldas (2021-2025).'
            ],
            [
                'nombre' => 'mateo ramírez',
                'estudios' => 'Ingenieria industrial - Universidad Nacional (2016-2021). Universidad de los andes  (2022-2024).'
            ],
            [
                'nombre' => 'Luis Fernando montoya',
                'estudios' => 'Ingeniería de Telecomunicaciones - Universidad del Cauca (2018-2023).'
            ],
            [
                'nombre' => 'albeiro montes',
                'estudios' => 'Ingeniería de Sistemas - Universidad de Antioquia (2017-2022). Certificación en Cloud Computing AWS (2023).'
            ],
            [
                'nombre' => 'andres felipe diaz ',
                'estudios' => 'Ingeniería Informática - Universidad Tecnológica de Pereira (2019-2024).'
            ],
            [
                'nombre' => 'Paula Andrea Gómez',
                'estudios' => 'Ingeniería de Software - Universidad de Medellín (2018-2023). Diplomado en Ciberseguridad (2024).'
            ],
            [
                'nombre' => 'Roberto Carlos ',
                'estudios' => 'Ingeniería de Sistemas - Universidad Autónoma de Manizales (2016-2021). Especialización en Redes (2022).'
            ],
            [
                'nombre' => 'lionel andres',
                'estudios' => 'Ingeniería Electrónica - Universidad Pontificia Bolivariana (2017-2022). '
            ],
        ];

        foreach ($personas as $persona) {
            Persona::create($persona);
        }
    }
}
