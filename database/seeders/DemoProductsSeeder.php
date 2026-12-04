<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoProductsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Seeder de demonstração ignorado em produção.');

            return;
        }

        $this->call(DemoUsersSeeder::class);

        $store = Store::where('slug', Str::slug('Fortserve Demo Store'))->firstOrFail();

        $categories = [
            'tecnologia' => ['name' => 'Tecnologia', 'icon' => 'bi-cpu', 'description' => 'Dispositivos e soluções tecnológicas para o dia a dia.', 'sort_order' => 11],
            'telemoveis' => ['name' => 'Telemóveis', 'icon' => 'bi-phone', 'description' => 'Smartphones, tablets e acessórios de comunicação.', 'sort_order' => 12],
            'acessorios' => ['name' => 'Acessórios', 'icon' => 'bi-headphones', 'description' => 'Acessórios para tecnologia, informática e uso pessoal.', 'sort_order' => 13],
            'informatica' => ['name' => 'Informática', 'icon' => 'bi-laptop', 'description' => 'Computadores, acessórios e electrónica.', 'sort_order' => 3],
            'casa-e-decoracao' => ['name' => 'Casa e Decoração', 'icon' => 'bi-house-heart', 'description' => 'Mobiliário, decoração e utilidades para a casa.', 'sort_order' => 4],
            'moda-e-acessorios' => ['name' => 'Moda e Acessórios', 'icon' => 'bi-handbag', 'description' => 'Roupa, calçado e acessórios.', 'sort_order' => 5],
        ];

        foreach ($categories as $slug => $data) {
            Category::firstOrCreate(['slug' => $slug], $data);
        }

        $images = [
            'assets/products/img-1.webp',
            'assets/products/img-2.webp',
            'assets/products/img-3.webp',
            'assets/products/img-4.jpeg',
        ];

        $products = [
            [
                'name' => 'Smartphone Fortserve X 128GB Dual SIM',
                'category' => 'telemoveis',
                'price' => 185000,
                'compare_price' => 249000,
                'stock' => 28,
                'short' => 'Ecrã AMOLED 6,7", câmara tripla de 50MP e bateria de 5000mAh.',
                'image' => 1,
                'featured' => true,
                'sold' => 128,
                'rating' => 4.8,
            ],
            [
                'name' => 'Portátil Fortserve Air 14" 8GB 256GB SSD',
                'category' => 'informatica',
                'price' => 385000,
                'compare_price' => 459000,
                'stock' => 14,
                'short' => 'Ultraportátil leve com ecrã Full HD e arranque rápido em SSD.',
                'image' => 0,
                'featured' => true,
                'sold' => 74,
                'rating' => 4.7,
            ],
            [
                'name' => 'Auscultadores Bluetooth com Cancelamento de Ruído',
                'category' => 'acessorios',
                'price' => 42000,
                'compare_price' => 68000,
                'stock' => 46,
                'short' => 'Som envolvente, ANC e até 30 horas de bateria.',
                'image' => 2,
                'featured' => true,
                'sold' => 312,
                'rating' => 4.6,
            ],
            [
                'name' => 'Smartwatch Fortserve Fit com Monitor Cardíaco',
                'category' => 'tecnologia',
                'price' => 38000,
                'compare_price' => 52000,
                'stock' => 35,
                'short' => 'Acompanha treinos, sono e notificações directamente no pulso.',
                'image' => 3,
                'featured' => false,
                'sold' => 206,
                'rating' => 4.5,
            ],
            [
                'name' => 'Tablet Fortserve Tab 10" 64GB Wi-Fi',
                'category' => 'tecnologia',
                'price' => 145000,
                'compare_price' => null,
                'stock' => 19,
                'short' => 'Ideal para estudo, leitura e entretenimento em qualquer lugar.',
                'image' => 0,
                'featured' => false,
                'sold' => 63,
                'rating' => 4.4,
            ],
            [
                'name' => 'Teclado Mecânico Compacto com Retroiluminação',
                'category' => 'informatica',
                'price' => 29500,
                'compare_price' => 39000,
                'stock' => 52,
                'short' => 'Switches mecânicos, layout compacto e iluminação RGB discreta.',
                'image' => 1,
                'featured' => false,
                'sold' => 148,
                'rating' => 4.5,
            ],
            [
                'name' => 'Coluna Portátil Bluetooth à Prova de Água',
                'category' => 'acessorios',
                'price' => 27500,
                'compare_price' => null,
                'stock' => 41,
                'short' => 'Som potente e portátil para casa, praia ou viagem.',
                'image' => 2,
                'featured' => false,
                'sold' => 95,
                'rating' => 4.3,
            ],
            [
                'name' => 'Rato Sem Fios Ergonómico com Sensor Óptico',
                'category' => 'informatica',
                'price' => 12500,
                'compare_price' => 17900,
                'stock' => 60,
                'short' => 'Conforto para longas horas de trabalho e ligação sem fios estável.',
                'image' => 3,
                'featured' => false,
                'sold' => 234,
                'rating' => 4.4,
            ],
            [
                'name' => 'Mochila Urbana para Portátil 15,6"',
                'category' => 'moda-e-acessorios',
                'price' => 18900,
                'compare_price' => 25900,
                'stock' => 38,
                'short' => 'Compartimento acolchoado, tecido resistente e acabamento minimalista.',
                'image' => 1,
                'featured' => false,
                'sold' => 121,
                'rating' => 4.6,
            ],
            [
                'name' => 'Candeeiro de Mesa Minimalista com Luz LED',
                'category' => 'casa-e-decoracao',
                'price' => 15900,
                'compare_price' => null,
                'stock' => 44,
                'short' => 'Luz suave e design simples para secretária, sala ou quarto.',
                'image' => 2,
                'featured' => false,
                'sold' => 87,
                'rating' => 4.2,
            ],
            [
                'name' => 'Ténis Casual Urbano Unissexo',
                'category' => 'moda-e-acessorios',
                'price' => 22900,
                'compare_price' => 34900,
                'stock' => 33,
                'short' => 'Conforto diário com sola amortecida e estilo casual.',
                'image' => 3,
                'featured' => false,
                'sold' => 178,
                'rating' => 4.3,
            ],
            [
                'name' => 'Suporte Tripé para Telemóvel e Tablete',
                'category' => 'acessorios',
                'price' => 8900,
                'compare_price' => null,
                'stock' => 72,
                'short' => 'Ajustável e estável para filmar, fotografar ou ver vídeos.',
                'image' => 0,
                'featured' => false,
                'sold' => 264,
                'rating' => 4.1,
            ],
            [
                'name' => 'Powerbank 20000mAh com Carregamento Rápido',
                'category' => 'acessorios',
                'price' => 13500,
                'compare_price' => 19900,
                'stock' => 65,
                'short' => 'Energia para vários dispositivos com saída USB-C de 22,5W.',
                'image' => 0,
                'featured' => true,
                'sold' => 341,
                'rating' => 4.7,
            ],
            [
                'name' => 'Cadeira Ergonómica de Escritório com Apoio Lombar',
                'category' => 'casa-e-decoracao',
                'price' => 98000,
                'compare_price' => 125000,
                'stock' => 12,
                'short' => 'Ajustável, confortável e pensada para longas jornadas de trabalho.',
                'image' => 1,
                'featured' => false,
                'sold' => 42,
                'rating' => 4.5,
            ],
        ];

        foreach ($products as $index => $item) {
            $slug = Str::slug($item['name']);

            $product = Product::withTrashed()->updateOrCreate(
                ['slug' => $slug],
                [
                    'store_id' => $store->id,
                    'category_id' => Category::where('slug', $item['category'])->value('id'),
                    'name' => $item['name'],
                    'sku' => 'FS-DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'short_description' => $item['short'],
                    'description' => $item['short']."\n\n".
                        'Produto de demonstração da loja '.$store->name.', pronto para testar o catálogo, '.
                        'o carrinho e o checkout do Fortserve Market. Inclui garantia e fatura legal.',
                    'price' => $item['price'],
                    'compare_price' => $item['compare_price'],
                    'stock' => $item['stock'],
                    'low_stock_threshold' => 5,
                    'status' => Product::STATUS_ACTIVE,
                    'rejection_reason' => null,
                    'is_featured' => $item['featured'],
                    'views' => 120 + ($index * 17),
                    'sold_count' => $item['sold'],
                    'rating_avg' => $item['rating'],
                    'rating_count' => max(1, (int) round($item['sold'] / 4)),
                    'approved_at' => now(),
                ],
            );

            if ($product->trashed()) {
                $product->restore();
            }

            $primary = $images[$item['image']];
            $secondary = $images[($item['image'] + 1) % count($images)];

            // Remove imagens antigas do produto de demonstração para manter o seed idempotente.
            $product->images()->whereNotIn('path', [$primary, $secondary])->delete();

            $product->images()->updateOrCreate(
                ['path' => $primary],
                ['is_primary' => true, 'sort_order' => 0],
            );

            $product->images()->updateOrCreate(
                ['path' => $secondary],
                ['is_primary' => false, 'sort_order' => 1],
            );
        }
    }
}
