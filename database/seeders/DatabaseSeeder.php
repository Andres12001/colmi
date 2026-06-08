<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@colmicv.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'country' => 'España',
            'email_verified_at' => now(),
        ]);

        // Plans
        Plan::create([
            'name' => 'Gratuito',
            'slug' => 'gratuito',
            'price' => 0,
            'max_cvs' => 1,
            'max_downloads_per_day' => 3,
            'max_analyses_per_day' => 3,
            'features' => ['1 CV', '3 descargas/día', '3 análisis/día', 'Plantillas básicas', 'Asistente IA limitado'],
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Premium',
            'slug' => 'premium',
            'price' => 4.99,
            'max_cvs' => 5,
            'max_downloads_per_day' => 20,
            'max_analyses_per_day' => 20,
            'features' => ['5 CVs', '20 descargas/día', '20 análisis/día', 'Todas las plantillas', 'Asistente IA completo'],
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Ilimitado',
            'slug' => 'ilimitado',
            'price' => 9.99,
            'max_cvs' => 999,
            'max_downloads_per_day' => 999,
            'max_analyses_per_day' => 999,
            'features' => ['CVs ilimitados', 'Descargas ilimitadas', 'Análisis ilimitados', 'Todas las plantillas', 'Asistente IA completo', 'Soporte prioritario'],
            'is_active' => true,
        ]);

        // Templates
        $templates = [
            ['name' => 'Profesional Clásico', 'slug' => 'profesional-clasico', 'is_premium' => false, 'description' => 'Diseño clásico y profesional, ideal para cualquier industria.', 'color_primary' => '#1a56db', 'color_secondary' => '#374151'],
            ['name' => 'Moderno Azul', 'slug' => 'moderno-azul', 'is_premium' => false, 'description' => 'Diseño moderno con barra lateral en azul oscuro.', 'color_primary' => '#1e3a5f', 'color_secondary' => '#2563eb'],
            ['name' => 'Minimalista', 'slug' => 'minimalista', 'is_premium' => false, 'description' => 'Limpio y minimalista, deja que tu contenido hable.', 'color_primary' => '#111827', 'color_secondary' => '#6b7280'],
            ['name' => 'Ejecutivo', 'slug' => 'ejecutivo', 'is_premium' => true, 'price' => 2.99, 'description' => 'Estilo ejecutivo con degradado elegante.', 'color_primary' => '#0f172a', 'color_secondary' => '#1e40af'],
            ['name' => 'Creativo', 'slug' => 'creativo', 'is_premium' => true, 'price' => 2.99, 'description' => 'Diseño creativo con toques de color vibrantes.', 'color_primary' => '#7c3aed', 'color_secondary' => '#ec4899'],
            ['name' => 'Tecnológico', 'slug' => 'tecnologico', 'is_premium' => false, 'description' => 'Inspirado en código, perfecto para perfiles tech.', 'color_primary' => '#0f172a', 'color_secondary' => '#22d3ee'],
            ['name' => 'Elegante Verde', 'slug' => 'elegante-verde', 'is_premium' => true, 'price' => 2.99, 'description' => 'Elegancia con acentos verdes sofisticados.', 'color_primary' => '#065f46', 'color_secondary' => '#10b981'],
            ['name' => 'Harvard', 'slug' => 'harvard', 'is_premium' => false, 'description' => 'Estilo académico clásico de Harvard: limpio, blanco y negro, tipografía serif tradicional.', 'color_primary' => '#000000', 'color_secondary' => '#374151'],
            ['name' => 'Corporativo Dorado', 'slug' => 'corporativo-dorado', 'is_premium' => true, 'price' => 2.99, 'description' => 'Diseño ejecutivo premium con header oscuro y elegantes acentos dorados.', 'color_primary' => '#1a1a2e', 'color_secondary' => '#c9a84c'],
            ['name' => 'Diagonal Gradiente', 'slug' => 'diagonal-gradiente', 'is_premium' => false, 'description' => 'Header con degradado azul-cian, barra lateral con skill bars y contenido principal limpio.', 'color_primary' => '#1d4ed8', 'color_secondary' => '#0ea5e9'],
            ['name' => 'Impacto Bold', 'slug' => 'impacto-bold', 'is_premium' => false, 'description' => 'Header carbón oscuro con acentos amarillo-ámbar y tipografía en mayúsculas de alto impacto.', 'color_primary' => '#1c1917', 'color_secondary' => '#f59e0b'],
            ['name' => 'Visual Pro', 'slug' => 'visual-pro', 'is_premium' => true, 'price' => 2.99, 'description' => 'Diseño con barras de habilidades visuales, timeline de experiencia y acento naranja vibrante.', 'color_primary' => '#f97316', 'color_secondary' => '#fb923c'],
        ];

        foreach ($templates as $template) {
            Template::create($template);
        }
    }
}
