<?php

namespace Database\Seeders;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Socio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Idempotente: el contenedor ejecuta el seeder en cada arranque
        if (User::where('email', 'admin@biblioteca.com')->exists()) {
            $this->command?->info('La base de datos ya contiene datos iniciales.');

            return;
        }

        $admin = User::create([
            'name' => 'Bibliotecario Admin',
            'email' => 'admin@biblioteca.com',
            'password' => Hash::make('password'),
        ]);

        $libros = collect([
            ['Cien años de soledad', 'Gabriel García Márquez', '9780307474728', 'Sudamericana', 1967, 'Literatura', 4],
            ['Pedro Páramo', 'Juan Rulfo', '9788437604183', 'FCE', 1955, 'Literatura', 3],
            ['El laberinto de la soledad', 'Octavio Paz', '9786071603470', 'FCE', 1950, 'Historia', 2],
            ['Breve historia del tiempo', 'Stephen Hawking', '9788498921380', 'Crítica', 1988, 'Ciencia', 3],
            ['Clean Code', 'Robert C. Martin', '9780132350884', 'Prentice Hall', 2008, 'Tecnología', 2],
            ['Laravel: Up & Running', 'Matt Stauffer', '9781098153267', "O'Reilly", 2023, 'Tecnología', 2],
            ['Docker Deep Dive', 'Nigel Poulton', '9781916585256', 'Independiente', 2023, 'Tecnología', 2],
            ['El principito', 'Antoine de Saint-Exupéry', '9788478887194', 'Salamandra', 1943, 'Infantil', 5],
            ['Así habló Zaratustra', 'Friedrich Nietzsche', '9788420651361', 'Alianza', 1883, 'Filosofía', 1],
            ['Historia del arte', 'Ernst Gombrich', '9780714832470', 'Phaidon', 1950, 'Arte', 2],
        ])->map(fn ($l) => Libro::create([
            'titulo' => $l[0], 'autor' => $l[1], 'isbn' => $l[2], 'editorial' => $l[3],
            'anio_publicacion' => $l[4], 'categoria' => $l[5],
            'ejemplares_totales' => $l[6], 'ejemplares_disponibles' => $l[6],
        ]));

        $socios = collect([
            ['Ana', 'López Martínez', 'UTD2026001', 'ana.lopez@alumno.mx', '6181234567'],
            ['Carlos', 'Hernández Ruiz', 'UTD2026002', 'carlos.hdz@alumno.mx', '6182345678'],
            ['María', 'García Soto', 'UTD2026003', 'maria.garcia@alumno.mx', '6183456789'],
            ['Jorge', 'Ramírez Díaz', 'UTD2026004', 'jorge.ramirez@alumno.mx', null],
            ['Lucía', 'Torres Vega', 'UTD2026005', 'lucia.torres@alumno.mx', '6185678901'],
        ])->map(fn ($s) => Socio::create([
            'nombre' => $s[0], 'apellidos' => $s[1], 'matricula' => $s[2],
            'email' => $s[3], 'telefono' => $s[4],
        ]));

        // Préstamos de ejemplo: [libro, socio, días desde préstamo, días de plazo, ¿devuelto?]
        $prestamos = [
            [0, 0, 3, 7, false],
            [4, 1, 10, 7, false],   // vencido
            [7, 2, 2, 14, false],
            [1, 3, 20, 7, true],
            [5, 4, 1, 7, false],
        ];

        foreach ($prestamos as [$li, $si, $hace, $plazo, $devuelto]) {
            $libro = $libros[$li];
            $inicio = today()->subDays($hace);

            Prestamo::create([
                'libro_id' => $libro->id,
                'socio_id' => $socios[$si]->id,
                'user_id' => $admin->id,
                'fecha_prestamo' => $inicio,
                'fecha_limite' => $inicio->copy()->addDays($plazo),
                'fecha_devolucion' => $devuelto ? $inicio->copy()->addDays($plazo - 1) : null,
            ]);

            if (! $devuelto) {
                $libro->decrement('ejemplares_disponibles');
            }
        }
    }
}
