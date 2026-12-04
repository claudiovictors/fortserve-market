<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Alimentar', 'icon' => 'bi-basket', 'description' => 'Produtos alimentares, bebidas e mercearia.'],
            ['name' => 'Construção', 'icon' => 'bi-bricks', 'description' => 'Materiais, ferramentas e equipamento de construção.'],
            ['name' => 'Informática', 'icon' => 'bi-laptop', 'description' => 'Computadores, acessórios e electrónica.'],
            ['name' => 'Casa e Decoração', 'icon' => 'bi-house-heart', 'description' => 'Mobiliário, decoração e utilidades para a casa.'],
            ['name' => 'Moda e Acessórios', 'icon' => 'bi-handbag', 'description' => 'Roupa, calçado e acessórios.'],
            ['name' => 'Beleza e Saúde', 'icon' => 'bi-heart-pulse', 'description' => 'Cosmética, cuidado pessoal e saúde.'],
            ['name' => 'Desporto e Lazer', 'icon' => 'bi-bicycle', 'description' => 'Equipamento desportivo e artigos de lazer.'],
            ['name' => 'Automóvel', 'icon' => 'bi-car-front', 'description' => 'Peças, acessórios e serviços automóveis.'],
            ['name' => 'Serviços', 'icon' => 'bi-briefcase', 'description' => 'Serviços profissionais e domésticos.'],
            ['name' => 'Bebé e Criança', 'icon' => 'bi-balloon', 'description' => 'Produtos para bebés e crianças.'],
        ];

        foreach ($categories as $index => $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }

        $email = env('ADMIN_EMAIL', 'admin@fortserve.ao');

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrador Fortserve',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Fortserve@2026')),
                'role' => User::ROLE_ADMIN,
                'status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        if (! $admin->isAdmin()) {
            $admin->update(['role' => User::ROLE_ADMIN, 'status' => 'active']);
        }

        // Contas e produtos de demonstração apenas em ambiente local/de teste.
        if (app()->environment(['local', 'testing'])) {
            $this->call(DemoProductsSeeder::class);
        }
    }
}
