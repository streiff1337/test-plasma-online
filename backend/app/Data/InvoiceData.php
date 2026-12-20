<?php

namespace App\Data;

use App\Enums\PaymentStatus;
use InvalidArgumentException;

final readonly class InvoiceData
{
    public int $totalKopecks;

    /** @param list<OrderItemData> $lines */
    public function __construct(
        public string $number,
        public string $filename,
        public bool $isTraining,
        public string $note,
        public PaymentStatus $paymentStatus,
        public array $lines,
    ) {
        $total = 0;
        foreach ($lines as $line) {
            $total += $line->lineTotalKopecks ?? throw new InvalidArgumentException('В счёте есть позиция без цены.');
        }

        $this->totalKopecks = $total;
    }
}
