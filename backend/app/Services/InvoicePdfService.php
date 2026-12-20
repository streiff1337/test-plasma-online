<?php

namespace App\Services;

use App\Data\OrderData;
use App\Enums\Scenario;
use Barryvdh\DomPDF\PDF;
use DomainException;

final readonly class InvoicePdfService
{
    public function __construct(private PDF $pdf) {}

    public function generate(OrderData $order): PDF
    {
        $invoice = $order->invoice ?? throw new DomainException('Счёт для заявки недоступен.');

        return $this->pdf
            ->setOption([
                'isPhpEnabled' => false,
                'isRemoteEnabled' => false,
                'isJavascriptEnabled' => false,
                'isFontSubsettingEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
            ])
            ->setPaper('a4')
            ->loadView('pdf.invoice', [
                'order' => $order,
                'invoice' => $invoice,
                'supplier' => config('demo.supplier_name'),
                'completed' => $order->scenario === Scenario::Completed,
                'money' => self::formatKopecks(...),
            ]);
    }

    private static function formatKopecks(int $kopecks): string
    {
        $rubles = number_format(intdiv($kopecks, 100), 0, ',', ' ');

        return sprintf('%s,%02d', $rubles, $kopecks % 100);
    }
}
