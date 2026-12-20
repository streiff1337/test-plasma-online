<?php

namespace App\Http\Controllers;

use App\Http\Requests\DownloadInvoiceRequest;
use App\Models\Order;
use App\Services\DemoScenarioService;
use App\Services\InvoicePdfService;
use Symfony\Component\HttpFoundation\Response;

final class DownloadInvoiceController
{
    public function __invoke(
        DownloadInvoiceRequest $request,
        Order $order,
        DemoScenarioService $scenarios,
        InvoicePdfService $pdf,
    ): Response {
        $data = $scenarios->current($order);
        abort_if($data->invoice === null, 404);

        if ($request->wantsOriginal()) {
            return response()->download(resource_path('invoices/invoice-demo.pdf'));
        }

        return $pdf->generate($data)->download($data->invoice->filename);
    }
}
