<?php

namespace Database\Seeders;

use App\Data\OrderData;
use App\Enums\Scenario;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class DatabaseSeeder extends Seeder
{
    public function run(OrderService $orders): void
    {
        $json = file_get_contents(__DIR__.'/data/order.json');
        $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($orders, $data) {
            $order = Order::updateOrCreate(['number' => $data['number']], [
                'currency' => $data['currency'],
                'payment_status' => $data['paymentStatus'],
                'payer' => $data['payer'],
                'invoice' => $data['invoice'],
            ]);

            foreach ($data['items'] as $row) {
                $order->items()->updateOrCreate(['position' => $row['id']], [
                    'client_name' => $row['clientName'],
                    'quantity' => $row['quantity'],
                    'unit' => $row['unit'],
                    'supplier_name' => $row['supplierName'],
                    'supplier_sku' => $row['supplierSku'],
                    'unit_price_kopecks' => $row['unitPriceKopecks'],
                    'shipping_eta' => $row['shippingEta'],
                ]);
            }

            $this->verify($orders->details($order, Scenario::Matching), $data);
        });
    }

    private function verify(OrderData $order, array $data): void
    {
        $rows = array_column($data['items'], null, 'id');
        if ($order->number !== config('demo.order_number')
            || count($rows) !== count($data['items'])
            || count($order->items) !== $data['totalCount']
            || count($order->invoice?->lines ?? []) !== $data['processedCount']
            || $order->invoice?->totalKopecks !== $data['totalKopecks']) {
            throw new RuntimeException('Данные заявки не совпадают с учебным заказом.');
        }

        foreach ($order->items as $item) {
            $row = $rows[$item->id] ?? null;
            if (!$row || $row['status'] !== ($item->offer ? 'matched' : 'pending')
                || $row['supplierName'] !== $item->offer?->name
                || $row['supplierSku'] !== $item->offer?->sku
                || $row['lineTotalKopecks'] !== $item->lineTotalKopecks) {
                throw new RuntimeException("Ошибка в позиции №{$item->id}");
            }
        }
    }
}
