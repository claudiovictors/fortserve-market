<?php

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\DemoProductsSeeder;
use Database\Seeders\DemoUsersSeeder;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->seed(DemoProductsSeeder::class);
});

test('demo seeders create the three users, an approved store and active products', function () {
    $admin = User::where('email', 'admin@fortservemarket.com')->first();
    $seller = User::where('email', 'vendedor@fortservemarket.com')->first();
    $customer = User::where('email', 'cliente@fortservemarket.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe(User::ROLE_SUPERADMIN)
        ->and($admin->isAdmin())->toBeTrue()
        ->and(Hash::check(DemoUsersSeeder::DEMO_PASSWORD, $admin->password))->toBeTrue()
        ->and($seller)->not->toBeNull()
        ->and($seller->role)->toBe(User::ROLE_SELLER)
        ->and($seller->hasApprovedStore())->toBeTrue()
        ->and($customer)->not->toBeNull()
        ->and($customer->role)->toBe(User::ROLE_CUSTOMER);

    $store = Store::where('user_id', $seller->id)->first();

    expect($store)->not->toBeNull()
        ->and($store->status)->toBe(Store::STATUS_APPROVED)
        ->and($store->products()->where('status', Product::STATUS_ACTIVE)->count())->toBeGreaterThanOrEqual(12);
});

test('running the demo seeder twice does not duplicate data', function () {
    $this->seed(DemoProductsSeeder::class);

    expect(User::whereIn('email', [
        'admin@fortservemarket.com',
        'vendedor@fortservemarket.com',
        'cliente@fortservemarket.com',
    ])->count())->toBe(3)
        ->and(Store::where('slug', 'fortserve-demo-store')->count())->toBe(1)
        ->and(Product::where('store_id', Store::where('slug', 'fortserve-demo-store')->value('id'))->count())->toBe(14);
});

test('the demo accounts can sign in with the shared password', function () {
    foreach ([
        'admin@fortservemarket.com',
        'vendedor@fortservemarket.com',
        'cliente@fortservemarket.com',
    ] as $email) {
        $user = User::where('email', $email)->firstOrFail();

        $this->post('/login', [
            'email' => $email,
            'password' => DemoUsersSeeder::DEMO_PASSWORD,
        ])->assertRedirect(route($user->dashboardRoute()));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout');
        $this->assertGuest();
    }
});

test('the header shows the role-aware user dropdown', function () {
    $admin = User::where('email', 'admin@fortservemarket.com')->first();
    $seller = User::where('email', 'vendedor@fortservemarket.com')->first();
    $customer = User::where('email', 'cliente@fortservemarket.com')->first();

    $this->actingAs($admin)->get('/')
        ->assertOk()
        ->assertSee('navbar-user-menu')
        ->assertSee('Meu perfil')
        ->assertSee('Dashboard')
        ->assertSee('Minhas compras')
        ->assertSee('Painel administrativo')
        ->assertSee('Terminar sessão');

    $this->actingAs($seller)->get('/')
        ->assertOk()
        ->assertSee('Minha loja')
        ->assertDontSee('Painel administrativo');

    $this->actingAs($customer)->get('/')
        ->assertOk()
        ->assertDontSee('Minha loja')
        ->assertDontSee('Painel administrativo');
});

test('the location action is icon only with a tooltip', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('aria-label="Explorar"', false)
        ->assertSee('data-tooltip="Explorar"', false)
        ->assertDontSee('<span>Explorar</span>', false);
});

test('logout works through the Breeze POST route', function () {
    $customer = User::where('email', 'cliente@fortservemarket.com')->first();

    $this->actingAs($customer)->post('/logout')->assertRedirect('/');

    $this->assertGuest();
});

test('the three roles respect the dashboard permissions', function () {
    $admin = User::where('email', 'admin@fortservemarket.com')->first();
    $seller = User::where('email', 'vendedor@fortservemarket.com')->first();
    $customer = User::where('email', 'cliente@fortservemarket.com')->first();

    $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    $this->actingAs($admin)->get('/seller/dashboard')->assertRedirect(route('dashboard'));

    $this->actingAs($seller)->get('/seller/dashboard')->assertOk();
    $this->actingAs($seller)->get('/admin/dashboard')->assertForbidden();

    $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
    $this->actingAs($customer)->get('/seller/dashboard')->assertRedirect(route('dashboard'));
});

test('the catalog exposes the demo products with valid local images', function () {
    $product = Product::where('slug', 'auscultadores-bluetooth-com-cancelamento-de-ruido')->firstOrFail();
    $smartphone = Product::where('slug', 'smartphone-fortserve-x-128gb-dual-sim')->firstOrFail();

    $this->get('/products')
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee(asset('assets/products/img-3.webp'), false);

    $this->get(route('products.show', $smartphone))
        ->assertOk()
        ->assertSee($smartphone->name);

    expect(file_exists(public_path('assets/products/img-1.webp')))->toBeTrue()
        ->and(file_exists(public_path('assets/products/img-2.webp')))->toBeTrue()
        ->and(file_exists(public_path('assets/products/img-3.webp')))->toBeTrue()
        ->and(file_exists(public_path('assets/products/img-4.jpeg')))->toBeTrue();
});
