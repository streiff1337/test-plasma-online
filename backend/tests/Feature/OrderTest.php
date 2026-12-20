<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private const URL = '/api/orders/853933';

    public function test_initial_order_matches_the_source(): void
    {
        $source = json_decode(file_get_contents(database_path('seeders/data/order.json')), true);
        $this->getJson(self::URL)->assertOk()
            ->assertJsonPath('data.scenario', 'matching')
            ->assertJsonPath('data.totalKopecks', 13178600)
            ->assertJsonPath('data.processedCount', 9)
            ->assertJsonPath('data.totalCount', 10)
            ->assertJsonPath('data.paymentStatus', 'unpaid')
            ->assertJsonPath('data.invoice.url', self::URL.'/invoice')
            ->assertJson(['data' => ['items' => $source['items'], 'payer' => $source['payer']]]);
    }

    public function test_received_hides_offers_and_prevents_invoice_download(): void
    {
        $response = $this->patchJson('/api/demo/scenario', ['scenario' => 'received'])
            ->assertOk()->assertJsonPath('data.processedCount', 0)
            ->assertJsonPath('data.totalKopecks', null)
            ->assertJsonPath('data.invoice', null)
            ->assertJsonPath('data.paymentStatus', null)
            ->assertJsonCount(10, 'data.items');

        foreach ($response->json('data.items') as $item) {
            $this->assertSame('pending', $item['status']);
            $this->assertNull($item['supplierName']);
            $this->assertNull($item['unitPriceKopecks']);
            $this->assertNull($item['lineTotalKopecks']);
        }

        $this->getJson(self::URL.'/invoice')->assertNotFound();
        $this->getJson(self::URL.'/invoice?source=original')->assertNotFound();
        $this->getJson(self::URL)->assertJsonPath('data.scenario', 'received');
    }

    public function test_scenario_changes_and_reset_do_not_mutate_items(): void
    {
        $before = Order::sole()->items->toArray();
        foreach (['received', 'review', 'matching', 'completed'] as $scenario) {
            $this->patchJson('/api/demo/scenario', compact('scenario'))
                ->assertOk()->assertJsonPath('data.scenario', $scenario);
        }

        $this->getJson(self::URL)->assertJsonPath('data.scenario', 'completed')
            ->assertJsonPath('data.totalKopecks', 13178600)
            ->assertJsonPath('data.items.9.unitPriceKopecks', null)
            ->assertJsonPath('data.paymentStatus', 'unpaid');
        $this->postJson('/api/demo/reset')->assertOk()->assertJsonPath('data.scenario', 'matching');
        $this->assertSame($before, Order::sole()->items->toArray());
    }

    public function test_only_the_demo_order_is_public(): void
    {
        $other = Order::sole()->replicate();
        $other->number = '853934';
        $other->save();

        $this->getJson('/api/orders/853934')->assertNotFound();
        $this->getJson('/api/orders/853934/invoice')->assertNotFound();
        $this->patchJson('/api/demo/scenario', ['scenario' => 'review'])
            ->assertOk()->assertJsonPath('data.number', '853933');
    }

    public function test_invalid_requests_do_not_change_the_scenario(): void
    {
        foreach ([null, 'paid', ['completed'], 123] as $scenario) {
            $this->patchJson('/api/demo/scenario', compact('scenario'))
                ->assertUnprocessable()->assertJsonValidationErrors('scenario');
        }

        $this->patchJson('/api/demo/scenario', [])->assertUnprocessable()->assertJsonValidationErrors('scenario');
        $this->getJson('/api/orders/123')->assertNotFound();
        $this->getJson('/api/orders/123/invoice')->assertNotFound();
        $this->getJson(self::URL)->assertJsonPath('data.scenario', 'matching');
    }
}
