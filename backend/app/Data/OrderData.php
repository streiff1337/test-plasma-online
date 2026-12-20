<?php

namespace App\Data;

use App\Enums\Scenario;

final readonly class OrderData
{
    /** @param list<OrderItemData> $items */
    public function __construct(
        public string $number,
        public string $currency,
        public Scenario $scenario,
        public PayerData $payer,
        public array $items,
        public ?InvoiceData $invoice,
    ) {}

    public function excludedItems(): array
    {
        return array_filter($this->items, fn (OrderItemData $item) => $item->offer === null);
    }
}
