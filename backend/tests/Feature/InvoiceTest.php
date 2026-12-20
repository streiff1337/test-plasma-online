<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\Process\Process;
use Tests\TestCase;

final class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private const ORDER = '/api/orders/853933';
    private const URL = self::ORDER.'/invoice';

    public function test_generated_pdf_contains_the_exact_priced_lines_and_payer(): void
    {
        $text = $this->invoiceText();
        $source = json_decode(file_get_contents(database_path('seeders/data/order.json')), true);
        $this->assertStringContainsString('Счёт № '.$source['invoice']['number'], $text);
        $this->assertStringContainsString('Заявка №853933 / Не оплачено', $text);
        $this->assertStringContainsString('ООО Учебный поставщик', $text);
        $this->assertStringContainsString('Не для реальных платежей', $text);
        foreach (['name', 'inn', 'kpp', 'email', 'address'] as $field) {
            $this->assertStringContainsString($source['payer'][$field], $text);
        }

        [$table, $excluded] = explode('Вне счёта', $text);
        foreach ($source['items'] as $row) {
            if ($row['status'] === 'pending') {
                $this->assertStringNotContainsString($row['clientName'], $table);
                $this->assertStringContainsString($row['clientName'], $excluded);
                continue;
            }

            $this->assertStringContainsString($row['supplierName'], $table);
            $this->assertStringContainsString($row['supplierSku'], $table);
            $this->assertStringContainsString($row['shippingEta'], $table);
            $this->assertStringContainsString(sprintf('%d %s %s %s',
                $row['quantity'],
                $row['unit'],
                number_format($row['unitPriceKopecks'] / 100, 2, ',', ' '),
                number_format($row['lineTotalKopecks'] / 100, 2, ',', ' '),
            ), $table);
        }
        $this->assertStringContainsString('9 из 10 Итого 131 786,00 ₽', $table);
        $this->assertStringContainsString('Ожидает подбора', $excluded);
    }

    public function test_api_and_pdf_use_the_same_current_prices_and_payment_status(): void
    {
        $order = Order::sole();
        $order->items()->where('position', 1)->increment('unit_price_kopecks', 1);
        $order->payment_status = 'paid';
        $order->save();

        $this->getJson(self::ORDER)
            ->assertJsonPath('data.items.0.lineTotalKopecks', 1630408)
            ->assertJsonPath('data.totalKopecks', 13178608)
            ->assertJsonPath('data.paymentStatus', 'paid');

        $text = $this->invoiceText();
        $this->assertStringContainsString('8 шт. 2 038,01 16 304,08', $text);
        $this->assertStringContainsString('Итого 131 786,08 ₽', $text);
        $this->assertStringContainsString('Заявка №853933 / Оплачено', $text);
    }

    public function test_completed_invoice_does_not_promise_further_matching(): void
    {
        $this->patchJson('/api/demo/scenario', ['scenario' => 'completed'])->assertOk();
        $text = $this->invoiceText();
        $this->assertStringNotContainsString('Ожидает подбора', $text);
        $this->assertStringContainsString('Товар не подобран', $text);
        $this->assertStringContainsString('Итого 131 786,00 ₽', $text);
    }

    public function test_the_original_file_is_available_for_comparison(): void
    {
        $response = $this->get(self::URL.'?source=original')->assertOk()->assertDownload('invoice-demo.pdf');
        $this->assertFileEquals(resource_path('invoices/invoice-demo.pdf'), $response->baseResponse->getFile()->getPathname());
    }

    public function test_unknown_invoice_source_is_rejected(): void
    {
        $this->getJson(self::URL.'?source=other')->assertUnprocessable()->assertJsonValidationErrors('source');
    }

    private function invoiceText(): string
    {
        $response = $this->get(self::URL)->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('invoice-demo.pdf');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $process = new Process(['pdftotext', '-raw', '-', '-']);
        $process->setInput($response->getContent())->mustRun();
        $text = $process->getOutput();
        $this->assertSame(1, substr_count($text, "\f"));

        return preg_replace('/\s+/u', ' ', $text);
    }
}
