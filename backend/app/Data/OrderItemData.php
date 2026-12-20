<?php

namespace App\Data;

use InvalidArgumentException;

final readonly class OrderItemData
{
    public ?int $lineTotalKopecks;

    public function __construct(
        public int $id,
        public string $clientName,
        public int $quantity,
        public string $unit,
        public ?OfferData $offer,
    ) {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Количество товара должно быть положительным.');
        }

        $this->lineTotalKopecks = $offer === null ? null : $quantity * $offer->unitPriceKopecks;
    }
}
