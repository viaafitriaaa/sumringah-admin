<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Promo;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerOrderingTest extends TestCase
{
    private Menu $menu;
    private int $option;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Customer ordering tests require SQLite :memory:.');
        }
        foreach ([
            '2026_11_15_020854_create_menus_table',
            '2026_11_15_144056_create_mejas_table',
            '2026_11_19_060307_create_settings_table',
            '2026_11_22_115112_create_promos_table',
            '2026_11_24_170000_create_customer_order_tables',
            '2026_11_24_180000_add_midtrans_fields_to_customer_payments',
            '2026_12_09_000000_add_table_qr_and_dine_in_timers',
        ] as $migration) {
            (require database_path("migrations/$migration.php"))->up();
        }

        config(['customer.tax_bps' => 1000, 'customer.simulate_payment' => true, 'payment.driver' => 'simulation']);
        Http::preventStrayRequests();
        $this->menu = Menu::create(['nama_menu' => 'Kwetiau Fixture', 'kategori' => 'Makanan', 'harga' => '17000.50', 'stok' => 4, 'status' => 'tersedia']);
        $this->option = $this->menu->options()->create(['name' => 'Bakso Fixture', 'price' => '2000.25', 'max_quantity' => 2, 'active' => true])->id;
        Meja::create(['kode_meja' => 'TEST-01', 'area' => 'SAL1', 'lantai' => 1, 'jenis_area' => 'Indoor', 'kapasitas' => 4, 'status' => 'Kosong']);
        Setting::create(['nama_usaha' => 'Outlet Fixture', 'jam_operasional' => ['rabu' => ['buka' => true, 'jam_buka' => '08:00', 'jam_tutup' => '22:00']]]);
    }

    public function test_catalog_uses_database_and_promo_period_in_jakarta(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 11, 24)->setTime(12, 0));
        foreach ([
            ['Promo Hari Ini', '2026-11-24', '2026-11-24', 'aktif'],
            ['Promo Lama', '2026-11-01', '2026-11-23', 'aktif'],
            ['Promo Besok', '2026-11-25', '2026-11-30', 'aktif'],
            ['Promo Nonaktif', '2026-11-24', '2026-11-24', 'nonaktif'],
        ] as [$name, $start, $end, $status]) {
            Promo::query()->insert(['nama_promo' => $name, 'tanggal_mulai' => $start, 'tanggal_selesai' => $end, 'status' => $status, 'jenis_promo' => 'diskon']);
        }

        $this->get('/pelanggan?meja=TEST-01')->assertOk()->assertSee('value="TEST-01"', false)
            ->assertSeeText('Outlet Fixture')->assertSeeText('Promo Hari Ini')
            ->assertDontSeeText('Promo Lama')->assertDontSeeText('Promo Besok')->assertDontSeeText('Promo Nonaktif');
        $this->get('/pelanggan/menu/makanan')->assertOk()->assertSeeText('Kwetiau Fixture')->assertSeeText('17.000,50')
            ->assertSee('customer/cat-nasi.png')->assertDontSeeText('Ilustrasi kategori');
        $this->get('/pelanggan/informasi')->assertOk()->assertSeeText('Buka 08:00–22:00 WIB');
        $this->get('/login')->assertOk();
    }

    public function test_uploaded_menu_photo_uses_public_disk_and_replaces_category_illustration(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('menus/menu-fixture.png', file_get_contents(public_path('customer/logo.png')));
        $this->menu->update(['foto' => '/storage/menus/menu-fixture.png']);

        $this->get('/pelanggan/menu/makanan')->assertOk()->assertSee('/storage/menus/menu-fixture.png')
            ->assertDontSee('customer/cat-nasi.png');
        $this->get('/pelanggan/item/'.$this->menu->id)->assertOk()->assertSee('/storage/menus/menu-fixture.png');

        $this->menu->update(['foto' => 'menus/../logos/private.png']);
        $this->get('/pelanggan/menu/makanan')->assertOk()->assertSee('customer/cat-nasi.png')
            ->assertDontSee('logos/private.png');
    }

    public function test_data_check_reports_missing_media_without_altering_records(): void
    {
        Storage::fake('public');
        $this->menu->update(['foto' => 'menus/missing.png']);

        $this->artisan('customer:check-data')->expectsOutputToContain('Foto menu tersedia: 0/1')
            ->expectsOutputToContain('Referensi foto ada')->assertExitCode(1);

        $this->assertDatabaseHas('menus', ['id' => $this->menu->id, 'foto' => 'menus/missing.png']);
    }

    public function test_staff_can_create_download_rotate_and_disable_a_table_qr(): void
    {
        $table = Meja::query()->sole();
        $store = route('admin.tables.store', $table);
        $show = route('admin.tables.show', $table);
        $this->post($store)->assertRedirect('/login');
        $this->actingAs((new User)->forceFill(['id' => 10, 'role' => 'customer']))
            ->post($store)->assertForbidden();

        $this->actingAs((new User)->forceFill(['id' => 11, 'role' => 'owner']));
        $this->post($store)->assertRedirect($show);
        $firstToken = $table->refresh()->qr_token;
        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}$/', $firstToken);
        $this->post($store)->assertRedirect($show);
        $this->assertSame($firstToken, $table->refresh()->qr_token);

        config(['app.url' => 'https://orders.example.test']);
        $this->get($show)->assertOk()->assertSee('https://orders.example.test/pelanggan/scan/'.$firstToken);
        $this->get(route('admin.tables.image', ['meja' => $table, 'download' => 1]))
            ->assertOk()->assertHeader('Content-Disposition', 'attachment; filename="qr-meja-'.$table->id.'.svg"')
            ->assertSee('<svg', false);

        $this->actingAs((new User)->forceFill(['id' => 12, 'role' => 'pegawai']))
            ->patch(route('admin.tables.update', $table))->assertRedirect($show);
        $secondToken = $table->refresh()->qr_token;
        $this->assertNotSame($firstToken, $secondToken);
        $this->get('/pelanggan/scan/'.$firstToken)->assertRedirect('/pelanggan')->assertSessionHasErrors('cart');
        $this->delete(route('admin.tables.destroy', $table))->assertRedirect(route('admin.tables.index'));
        $this->get($show)->assertNotFound();
        $this->get('/pelanggan/scan/'.$secondToken)->assertRedirect('/pelanggan')->assertSessionHasErrors('cart');
        $this->assertNull($table->refresh()->qr_token);
    }

    public function test_scan_selects_the_table_for_orders_and_preserves_an_existing_cart(): void
    {
        $table = Meja::query()->sole();
        $token = str_repeat('a', 32);
        $table->forceFill(['qr_token' => $token])->save();
        $other = $table->replicate()->forceFill(['kode_meja' => 'TEST-02', 'qr_token' => str_repeat('b', 32)]);
        $other->save();

        $this->get('/pelanggan/scan/'.$token)->assertRedirect(route('customer.catalog'));
        $this->get(route('customer.catalog'))->assertSeeText('Meja TEST-01 sudah dipilih.');
        $state = $this->postJson('/pelanggan/keranjang', $this->item())->assertOk()
            ->assertJsonPath('table', 'TEST-01')->json();
        $this->get('/pelanggan/scan/'.$other->qr_token)->assertRedirect('/pelanggan')->assertSessionHasErrors('cart');
        $this->getJson('/pelanggan/keranjang')->assertJsonPath('table', 'TEST-01')->assertJsonCount(1, 'lines');

        $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertOk();
        $this->assertDatabaseHas('orders', ['meja_id' => $table->id, 'table_code' => 'TEST-01']);
        $otherToken = $other->qr_token;
        $other->delete();
        $this->get('/pelanggan/scan/'.$otherToken)->assertRedirect('/pelanggan')->assertSessionHasErrors('cart');
    }

    public function test_dine_in_timer_begins_on_verified_payment_and_staff_can_close_it(): void
    {
        $this->freezeSecond();
        $this->selectTable();
        $state = $this->postJson('/pelanggan/keranjang', $this->item())->assertOk()->assertJsonPath('dineInLimit', true)->json();
        $this->get('/pelanggan/pembayaran')->assertSeeText('Pesanan makan di tempat di bawah Rp30.000');
        $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertOk();
        $order = Order::query()->sole();
        $this->assertNull($order->dine_in_deadline_at);

        $this->travel(15)->minutes();
        $pay = route('customer.payment.simulate', $order->number);
        $this->post($pay)->assertRedirect(route('customer.success', $order->number));
        $deadline = $order->refresh()->dine_in_deadline_at;
        $this->assertEquals(now()->addHour(), $deadline);
        $this->get(route('customer.success', $order->number))->assertSeeText('Batas makan di tempat 1 jam');

        $this->travel(61)->minutes();
        $this->post($pay)->assertRedirect(route('customer.success', $order->number));
        $this->assertEquals($deadline, $order->refresh()->dine_in_deadline_at);
        $this->get(route('admin.tables.timers'))->assertRedirect('/login');
        $this->actingAs((new User)->forceFill(['id' => 11, 'role' => 'owner']));
        $this->get(route('admin.tables.index'))->assertOk()->assertSeeText('QR per meja');
        $this->get(route('admin.tables.timers'))->assertOk()->assertSeeText('Waktu habis')->assertSeeText($order->number);
        $this->patch(route('admin.tables.timers.close', $order))->assertRedirect(route('admin.tables.index').'#timer');
        $this->get(route('admin.tables.timers'))->assertDontSeeText($order->number);
        $this->assertSame(Order::CONFIRMED, $order->refresh()->status);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('unlimitedDineInOrders')]
    public function test_dine_in_timer_does_not_apply_outside_the_rule(string $type, int $price): void
    {
        config(['customer.tax_bps' => 0]);
        $this->menu->update(['harga' => $price]);
        $this->selectTable();
        $this->postJson('/pelanggan/keranjang', $this->item())->assertOk();
        $state = $this->postJson('/pelanggan/keranjang', ['action' => 'details', 'type' => $type])
            ->assertOk()->assertJsonPath('dineInLimit', false)->json();
        $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertOk();
        $order = Order::query()->sole();
        $this->post(route('customer.payment.simulate', $order->number))->assertRedirect();
        $this->assertNull($order->refresh()->dine_in_deadline_at);
    }

    public static function unlimitedDineInOrders(): array
    {
        return [
            'exact threshold' => ['dine-in', 30000],
            'above threshold' => ['dine-in', 35000],
            'takeaway under threshold' => ['takeaway', 25000],
        ];
    }

    public function test_invalid_table_out_of_stock_and_invalid_options_are_rejected(): void
    {
        $this->postJson('/pelanggan/keranjang', $this->item())->assertUnprocessable()->assertJsonValidationErrors('cart');
        $this->postJson('/pelanggan/meja', ['code' => 'BUKAN-MEJA'])->assertUnprocessable();
        $this->selectTable();
        $this->postJson('/pelanggan/keranjang', $this->item(5))->assertUnprocessable();
        $this->postJson('/pelanggan/keranjang', $this->item(1, [$this->option => 3]))->assertUnprocessable();
        $this->postJson('/pelanggan/keranjang', $this->item(1, [999 => 1]))->assertUnprocessable();

        $line = $this->postJson('/pelanggan/keranjang', $this->item())->assertOk()->json('lines.0.id');
        $this->getJson('/pelanggan/keranjang')->assertJsonPath('lines.0.id', $line)->assertJsonPath('table', 'TEST-01');
        $this->postJson('/pelanggan/keranjang', ['action' => 'quantity', 'line' => $line, 'quantity' => 3])->assertOk()->assertJsonPath('totals.count', 3);
        $this->postJson('/pelanggan/keranjang', ['action' => 'remove', 'line' => $line])->assertOk()->assertJsonCount(0, 'lines');
        $this->menu->update(['status' => 'habis']);
        $this->postJson('/pelanggan/keranjang', $this->item())->assertUnprocessable();
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_prices_snapshot_idempotency_and_payment_are_server_controlled(): void
    {
        $this->selectTable();
        $state = $this->postJson('/pelanggan/keranjang', $this->item(2, [$this->option => 1]) + ['price' => 1])->assertOk()
            ->assertJsonPath('totals.subtotal', 3800150)->assertJsonPath('totals.tax', 380015)->assertJsonPath('totals.total', 4180165)->json();
        $this->postJson('/pelanggan/pembayaran', $this->checkout($state) + ['total' => 1, 'paid' => true])->assertOk();
        $order = Order::query()->sole();
        $this->assertSame('awaiting_payment', $order->status);
        $this->assertSame('pending', $order->payment->status);
        $this->assertEquals(4180165, $order->payment->amount_cents);
        $this->assertEquals(1900075, $order->items->sole()->unit_price_cents);
        $this->assertEquals(2, $this->menu->fresh()->stok);

        $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertOk()->assertJsonPath('url', route('customer.payment', $order->number));
        $this->assertDatabaseCount('orders', 1);
        $this->assertEquals(2, $this->menu->fresh()->stok);
        $this->get(route('customer.success', $order->number))->assertRedirect(route('customer.order', $order->number));
        $this->post(route('customer.payment.simulate', $order->number))->assertRedirect(route('customer.success', $order->number));
        $this->assertSame('paid', $order->payment()->first()->status);
        $this->get(route('customer.order', $order->number))->assertOk()->assertSeeText('Rp41.801,65')->assertSeeText('Kwetiau Fixture');

        $this->app['session']->flush();
        $this->get(route('customer.order', $order->number))->assertNotFound();
        $this->post(route('customer.payment.simulate', $order->number))->assertNotFound();
    }

    public function test_stale_quotes_fail_and_cancelling_pending_payment_restores_stock_once(): void
    {
        $this->selectTable();
        $state = $this->postJson('/pelanggan/keranjang', $this->item(4))->assertOk()->json();
        $this->menu->update(['harga' => 18000]);
        $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertUnprocessable();
        $this->assertDatabaseCount('orders', 0);
        $this->assertEquals(4, $this->menu->fresh()->stok);

        $updated = $this->getJson('/pelanggan/keranjang')->assertOk()->json();
        $this->postJson('/pelanggan/pembayaran', $this->checkout($updated))->assertOk();
        $order = Order::query()->sole();
        $this->assertEquals(0, $this->menu->fresh()->stok);

        $this->app->instance('env', 'production');
        $this->post(route('customer.payment.simulate', $order->number), ['_token' => csrf_token()])->assertNotFound();
        $this->postJson('/pelanggan/pembayaran', $this->checkout($updated), ['X-CSRF-TOKEN' => csrf_token()])->assertStatus(503);
        $this->assertSame('pending', $order->payment()->first()->status);
        $this->app->instance('env', 'testing');

        $this->post(route('customer.payment.cancel', $order->number))->assertRedirect(route('customer.order', $order->number));
        $this->post(route('customer.payment.cancel', $order->number))->assertRedirect(route('customer.order', $order->number));
        $this->assertEquals(4, $this->menu->fresh()->stok);
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_midtrans_checkout_rounds_before_charging_and_syncs_verified_settlement(): void
    {
        $this->enableMidtrans();
        $status = 'pending';
        Http::fake(function ($request) use (&$status) {
            $order = Order::query()->sole();

            return Http::response($this->gateway($order, $request->method() === 'POST' ? 'pending' : $status)
                + ['settlement_time' => '2026-11-24 13:03:00']);
        });

        $order = $this->placeMidtransOrder(duplicate: true);
        $this->assertSame(Payment::MIDTRANS, $order->payment->provider);
        $this->assertEquals(1870100, $order->total_cents);
        $this->assertEquals(45, $order->rounding_cents);
        $this->assertEquals(3, $this->menu->fresh()->stok);
        Http::assertSent(fn ($request) => $request->url() === 'https://api.sandbox.midtrans.com/v2/charge'
            && $request['transaction_details']['order_id'] === $order->number
            && $request['transaction_details']['gross_amount'] === 18701);
        $this->assertSame(1, Http::recorded(fn ($request) => str_ends_with($request->url(), '/charge'))->count());

        $paymentUrl = route('customer.payment', $order->number);
        $this->get($paymentUrl)->assertOk()->assertSeeText('Midtrans Sandbox')->assertSee('/qr-code')
            ->assertDontSee('fake-server')->assertDontSee('fake-secret');
        $this->get($paymentUrl)->assertOk();
        $this->post(route('customer.payment.simulate', $order->number))->assertNotFound();
        $status = 'settlement';
        $this->postJson(route('customer.payment.status', $order->number), ['status' => 'paid'])
            ->assertOk()->assertJsonPath('redirect', route('customer.success', $order->number));
        $this->assertSame(Order::CONFIRMED, $order->fresh()->status);
        $this->assertSame('paid', $order->payment()->first()->status);
        $this->assertSame('2026-11-24 14:03:00', $order->fresh()->dine_in_deadline_at->timezone('Asia/Jakarta')->toDateTimeString());
        $this->get(route('customer.success', $order->number))->assertOk()->assertSeeText('Pembayaran Berhasil!');
        $this->get(route('customer.order', $order->number))->assertSeeText('Pembulatan QRIS');

        $this->app['session']->flush();
        $this->postJson(route('customer.payment.status', $order->number))->assertNotFound();
        $this->get(route('customer.order', $order->number))->assertNotFound();
    }

    public function test_ambiguous_charge_is_recovered_using_status_without_charging_twice(): void
    {
        $this->enableMidtrans();
        Http::fake(function ($request) {
            if ($request->method() === 'POST') {
                return Http::failedConnection();
            }

            return Http::response($this->gateway(Order::query()->sole(), 'pending'));
        });
        $order = $this->placeMidtransOrder();
        $this->assertNotNull($order->payment->charge_started_at);
        $this->assertNull($order->payment->provider_reference);

        $this->postJson(route('customer.payment.status', $order->number), ['retry' => true])
            ->assertOk()->assertJsonPath('qrUrl', 'https://api.sandbox.midtrans.com/v2/qris/550e8400-e29b-41d4-a716-446655440000/qr-code');
        $this->assertSame(1, Http::recorded(fn ($request) => str_ends_with($request->url(), '/charge'))->count());
        $this->assertDatabaseCount('orders', 1);
        $this->assertEquals(3, $this->menu->fresh()->stok);
    }

    public function test_first_charge_refused_by_midtrans_leaves_order_safe_to_cancel(): void
    {
        $this->enableMidtrans();
        Http::fake(['https://api.sandbox.midtrans.com/v2/charge' => Http::response(['error' => 'Access denied'], 403)]);
        $order = $this->placeMidtransOrder();
        $this->assertNull($order->payment->charge_started_at);
        $this->assertEquals(3, $this->menu->fresh()->stok);

        $this->get(route('customer.payment', $order->number))->assertSeeText('Coba Lagi');
        $this->post(route('customer.payment.cancel', $order->number))->assertRedirect(route('customer.order', $order->number));
        $this->assertEquals(4, $this->menu->fresh()->stok);
        $this->assertSame(Order::CANCELLED, $order->fresh()->status);
        Http::assertSentCount(1);
    }

    public function test_webhook_checks_signature_amount_and_authoritative_status_idempotently(): void
    {
        $this->enableMidtrans();
        $status = 'pending';
        $override = [];
        Http::fake(function () use (&$status, &$override) {
            return Http::response($override + $this->gateway(Order::query()->sole(), $status));
        });
        $order = $this->placeMidtransOrder();

        $url = route('payments.midtrans.notification');
        $pending = $this->gateway($order, 'pending');
        $settlement = $this->gateway($order, 'settlement');
        $this->postJson($url, $this->signed($settlement, 'fake-server'))->assertUnauthorized();
        $this->postJson($url, $this->signed(['gross_amount' => '1.00'] + $settlement))->assertUnprocessable();
        $this->postJson($url, $this->signed(['currency' => 'USD'] + $settlement))->assertUnprocessable();
        Http::assertNotSent(fn ($request) => $request->method() === 'GET');

        $this->postJson($url, $this->signed($settlement))->assertOk();
        $this->assertSame('pending', $order->payment()->first()->status);
        $status = 'settlement';
        $override = ['gross_amount' => '1.00'];
        $this->postJson($url, $this->signed($settlement))->assertStatus(503);
        $this->assertSame('pending', $order->payment()->first()->status);
        $override = [];
        $this->postJson($url, $this->signed($pending))->assertOk();
        $paidAt = $order->payment()->first()->paid_at;
        $this->postJson($url, $this->signed($settlement))->assertOk();
        $this->assertEquals($paidAt, $order->payment()->first()->paid_at);
        $this->assertSame(Order::CONFIRMED, $order->fresh()->status);
        $this->assertEquals(3, $this->menu->fresh()->stok);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('terminalGatewayStatuses')]
    public function test_terminal_gateway_status_releases_stock_once(string $terminal, string $label): void
    {
        $this->enableMidtrans();
        $status = 'pending';
        Http::fake(function ($request) use (&$status) {
            if (str_ends_with($request->url(), '/cancel')) {
                $status = 'cancel';

                return Http::response(['status_code' => '200']);
            }

            return Http::response($this->gateway(Order::query()->sole(), $status));
        });
        $order = $this->placeMidtransOrder();
        $this->assertEquals(3, $this->menu->fresh()->stok);

        if ($terminal === 'cancel') {
            $this->post(route('customer.payment.cancel', $order->number))->assertRedirect(route('customer.order', $order->number));
        } else {
            $status = $terminal;
            $this->artisan('customer:sync-payments')->assertSuccessful();
        }
        $this->postJson(route('customer.payment.status', $order->number))->assertJsonPath('redirect', route('customer.order', $order->number));
        $this->post(route('customer.payment.cancel', $order->number))->assertRedirect(route('customer.order', $order->number));
        $this->assertEquals(4, $this->menu->fresh()->stok);
        $this->assertSame($terminal, $order->payment()->first()->provider_status);
        $this->get(route('customer.order', $order->number))->assertSeeText($label);
    }

    public static function terminalGatewayStatuses(): array
    {
        return [
            ['cancel', 'Pesanan dibatalkan'],
            ['expire', 'Pembayaran kedaluwarsa'],
            ['deny', 'Pembayaran gagal'],
        ];
    }

    public function test_settlement_winning_a_cancel_race_keeps_stock_allocated(): void
    {
        $this->enableMidtrans();
        $status = 'pending';
        Http::fake(function ($request) use (&$status) {
            if (str_ends_with($request->url(), '/cancel')) {
                $status = 'settlement';

                return Http::response(['status_code' => '412']);
            }

            return Http::response($this->gateway(Order::query()->sole(), $status));
        });
        $order = $this->placeMidtransOrder();
        $this->post(route('customer.payment.cancel', $order->number))->assertRedirect(route('customer.success', $order->number));
        $this->assertSame(Order::CONFIRMED, $order->fresh()->status);
        $this->assertEquals(3, $this->menu->fresh()->stok);
    }

    public function test_production_midtrans_option_never_makes_a_gateway_request(): void
    {
        $this->enableMidtrans();
        config(['payment.midtrans.is_production' => true]);
        Http::fake();
        $this->selectTable();
        $state = $this->postJson('/pelanggan/keranjang', $this->item())->assertOk()->json();
        $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertStatus(503);
        $this->assertDatabaseCount('orders', 0);
        Http::assertNothingSent();
    }

    public function test_qris_amount_limit_is_validated_before_order_or_stock_changes(): void
    {
        $this->enableMidtrans();
        Http::fake();
        $this->selectTable();
        $this->menu->update(['harga' => 10000001]);
        $state = $this->postJson('/pelanggan/keranjang', $this->item())->assertOk()->json();
        $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertUnprocessable()->assertJsonValidationErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertEquals(4, $this->menu->fresh()->stok);
        Http::assertNothingSent();
    }

    private function enableMidtrans(): void
    {
        config([
            'payment.driver' => 'midtrans',
            'payment.midtrans.is_production' => false,
            'payment.midtrans.server_key' => 'fake-server',
            'payment.midtrans.signature_secret' => 'fake-secret',
        ]);
    }

    private function placeMidtransOrder(bool $duplicate = false): Order
    {
        $this->selectTable();
        $state = $this->postJson('/pelanggan/keranjang', $this->item())->assertOk()->json();
        $this->postJson('/pelanggan/pembayaran', $this->checkout($state) + ['total' => 1])->assertOk();
        if ($duplicate) {
            $this->postJson('/pelanggan/pembayaran', $this->checkout($state))->assertOk();
        }

        return Order::query()->sole();
    }

    private function gateway(Order $order, string $status): array
    {
        return [
            'order_id' => $order->number, 'transaction_id' => '550e8400-e29b-41d4-a716-446655440000',
            'gross_amount' => number_format($order->total_cents / 100, 2, '.', ''), 'currency' => 'IDR',
            'payment_type' => 'qris', 'transaction_status' => $status,
            'status_code' => match ($status) {
                'pending' => '201',
                'expire' => '407',
                default => '200',
            },
            'fraud_status' => 'accept', 'transaction_time' => '2026-11-24 13:00:00', 'expiry_time' => '2026-11-24 13:15:00',
        ];
    }

    private function signed(array $data, string $secret = 'fake-secret'): array
    {
        return $data + ['signature_key' => hash('sha512', $data['order_id'].$data['status_code'].$data['gross_amount'].$secret)];
    }

    private function selectTable(): void
    {
        $this->post('/pelanggan/meja', ['code' => 'TEST-01'])->assertRedirect('/pelanggan');
    }

    private function item(int $quantity = 1, array $options = []): array
    {
        return ['action' => 'item', 'menu' => $this->menu->id, 'quantity' => $quantity, 'options' => $options, 'note' => 'Tanpa saus'];
    }

    private function checkout(array $state): array
    {
        return ['checkout_key' => $state['key'], 'quote' => $state['signature'], 'name' => 'Pelanggan Fixture', 'payment' => 'qris', 'consent' => true];
    }
}
