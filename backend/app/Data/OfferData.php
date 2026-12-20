<?php

namespace App\Data;

use InvalidArgumentException;

final readonly class OfferData
{
    public function __construct(
        public string $name,
        public string $sku,
        public int $unitPriceKopecks,
        public ?string $shippingEta,
    ) {
        if ($unitPriceKopecks < 0) {
            throw new InvalidArgumentException('Цена товара не может быть отрицательной.');
        }
    }
}
