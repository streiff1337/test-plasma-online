<?php

namespace App\Services;

use App\Data\InvoiceData;
use App\Data\OfferData;
use App\Data\OrderData;
use App\Data\OrderItemData;
use App\Data\PayerData;
use App\Enums\Scenario;
use App\Models\Order;
use App\Models\OrderItem;

final class OrderService
{
    public function details(Order $order, Scenario $scenario): OrderData
    {
        $order->loadMissing('items');
        $items = $order->items->map(fn (OrderItem $item) => $this->item($item, $scenario));
        $lines = $items->filter(fn (OrderItemData $item) => $item->offer !== null)->values();

        $invoice = $lines->isEmpty() ? null : new InvoiceData(
            number: $order->invoice['number'],
            filename: $order->invoice['filename'],
            isTraining: $order->invoice['isTraining'],
            note: $order->invoice['note'],
            paymentStatus: $order->payment_status,
            lines: $lines->all(),
        );

        return new OrderData(
            number: $order->number,
            currency: $order->currency,
            scenario: $scenario,
            payer: new PayerData(...$order->payer),
            items: $items->all(),
            invoice: $invoice,
        );
    }

    private function item(OrderItem $item, Scenario $scenario): OrderItemData
    {
        $offer = null;
        if ($scenario->showsOffers() && $item->unit_price_kopecks !== null) {
            $offer = new OfferData(
                name: $item->supplier_name,
                sku: $item->supplier_sku,
                unitPriceKopecks: $item->unit_price_kopecks,
                shippingEta: $item->shipping_eta,
            );
        }

        return new OrderItemData(
            id: $item->position,
            clientName: $item->client_name,
            quantity: $item->quantity,
            unit: $item->unit,
            offer: $offer,
        );
    }
}
