<?php

namespace App\Http\Resources;

use App\Data\OrderData;
use App\Data\OrderItemData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class OrderResource extends JsonResource
{
    public function __construct(OrderData $resource)
    {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        $order = $this->resource;
        $invoice = $order->invoice;

        return [
            'number' => $order->number,
            'scenario' => $order->scenario->value,
            'currency' => $order->currency,
            'payer' => $order->payer,
            'totalCount' => count($order->items),
            'processedCount' => count($invoice?->lines ?? []),
            'totalKopecks' => $invoice?->totalKopecks,
            'paymentStatus' => $invoice?->paymentStatus->value,
            'invoice' => $invoice === null ? null : [
                'number' => $invoice->number,
                'filename' => $invoice->filename,
                'isTraining' => $invoice->isTraining,
                'note' => $invoice->note,
                'url' => route('orders.invoice', $order->number, false),
            ],
            'items' => array_map($this->item(...), $order->items),
        ];
    }

    private function item(OrderItemData $item): array
    {
        return [
            'id' => $item->id,
            'clientName' => $item->clientName,
            'quantity' => $item->quantity,
            'unit' => $item->unit,
            'status' => $item->offer === null ? 'pending' : 'matched',
            'supplierName' => $item->offer?->name,
            'supplierSku' => $item->offer?->sku,
            'unitPriceKopecks' => $item->offer?->unitPriceKopecks,
            'lineTotalKopecks' => $item->lineTotalKopecks,
            'shippingEta' => $item->offer?->shippingEta,
        ];
    }
}
