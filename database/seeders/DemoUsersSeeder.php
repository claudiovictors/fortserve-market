<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Store;
use App\Models\StoreApplication;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoUsersSeeder extends Seeder
{
    public const DEMO_PASSWORD = 'Fortserve@2026';
    public const DEMO_SELLER_EMAIL = 'vendedor@fortservemarket.com';

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Seeder de demonstração ignorado em produção.');

            return;
        }

        $users = [
            [
                'name' => 'Administrador Fortserve',
                'email' => 'admin@fortservemarket.com',
                'role' => User::ROLE_SUPERADMIN,
                'status' => 'active',
                'phone' => '+244 900 000 001',
            ],
            [
                'name' => 'Vendedor Fortserve',
                'email' => self::DEMO_SELLER_EMAIL,
                'role' => User::ROLE_SELLER,
                'status' => 'active',
                'phone' => '+244 900 000 002',
            ],
            [
                'name' => 'Cliente Fortserve',
                'email' => 'cliente@fortservemarket.com',
                'role' => User::ROLE_CUSTOMER,
                'status' => 'active',
                'phone' => '+244 900 000 003',
            ],
        ];

        $models = [];

        foreach ($users as $data) {
            $models[$data['email']] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make(self::DEMO_PASSWORD),
                    'role' => $data['role'],
                    'status' => $data['status'],
                    'phone' => $data['phone'],
                    'email_verified_at' => now(),
                ],
            );
        }

        $seller = $models[self::DEMO_SELLER_EMAIL];
        $category = Category::where('slug', 'informatica')->first() ?? Category::active()->first();

        $store = Store::withTrashed()->updateOrCreate(
            ['user_id' => $seller->id],
            [
                'category_id' => $category?->id,
                'name' => 'Fortserve Demo Store',
                'slug' => Str::slug('Fortserve Demo Store'),
                'description' => 'Loja de demonstração do Fortserve Market com produtos de tecnologia, informática e acessórios.',
                'phone' => '+244 923 000 111',
                'email' => 'loja@fortservemarket.com',
                'province' => 'Luanda',
                'municipality' => 'Talatona',
                'address' => 'Avenida da Demonstração, 100',
                'logo' => 'assets/images/logo.png',
                'banner' => 'assets/banners/banner-1.jpeg',
                'status' => Store::STATUS_APPROVED,
                'is_official' => true,
                'rejection_reason' => null,
                'reviewed_by' => $models['admin@fortservemarket.com']->id,
                'approved_at' => now(),
                'suspended_at' => null,
            ],
        );

        if ($store->trashed()) {
            $store->restore();
        }

        StoreApplication::updateOrCreate(
            ['user_id' => $seller->id],
            [
                'store_id' => $store->id,
                'category_id' => $category?->id,
                'applicant_type' => 'owner',
                'owner_name' => $seller->name,
                'document_type' => 'bi',
                'document_number' => 'DEMO' . str_pad((string) $seller->id, 6, '0', STR_PAD_LEFT),
                'photo_path' => 'assets/images/logo.png',
                'document_path' => 'assets/images/logo.png',
                'store_name' => $store->name,
                'store_description' => $store->description,
                'business_phone' => $store->phone,
                'business_email' => $store->email,
                'province' => $store->province,
                'municipality' => $store->municipality,
                'store_address' => $store->address,
                'logo_path' => $store->logo,
                'banner_path' => $store->banner,
                'terms_accepted' => true,
                'terms_accepted_at' => now(),
                'status' => StoreApplication::STATUS_APPROVED,
                'rejection_reason' => null,
                'reviewed_by' => $models['admin@fortservemarket.com']->id,
                'reviewed_at' => now(),
                'submitted_at' => now(),
            ],
        );
    }
}
