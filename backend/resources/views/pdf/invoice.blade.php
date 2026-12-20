<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Учебный счёт {{ $invoice->number }}</title>
    <style>
        @page { margin: 32pt 34pt 42pt; }
        body { font: 9pt/1.25 "DejaVu Sans", sans-serif; color: #171a21; margin: 0; }
        table { border-collapse: collapse; width: 100%; table-layout: fixed; }
        td, th { text-align: left; vertical-align: top; }
        .brand { font-size: 17pt; font-weight: bold; color: #176b78; }
        .training { font-size: 9pt; text-align: right; color: #176b78; padding-top: 5pt; }
        .header { border-bottom: 1.5pt solid #176b78; padding-bottom: 7pt; }
        h1 { font-size: 19pt; margin: 13pt 0 2pt; }
        .muted { color: #505b6b; }
        .parties { margin: 12pt 0; background: #f4f6f7; }
        .parties td { padding: 9pt 10pt; font-size: 8pt; line-height: 1.35; }
        .parties b { font-size: 9pt; }
        .label { color: #176b78; font-size: 7pt; font-weight: bold; letter-spacing: .5pt; margin-bottom: 2pt; }
        .items th { padding: 6pt 4pt; font-size: 7.5pt; color: white; background: #176b78; }
        .items td { font-size: 9pt; padding: 5.5pt 4pt; border-bottom: .6pt solid #d6dce3; }
        .items tr { page-break-inside: avoid; }
        .items .meta { color: #505b6b; font-size: 7pt; padding-top: 2pt; }
        .num { text-align: right; white-space: nowrap; }
        .summary { page-break-inside: avoid; }
        .summary td { vertical-align: middle; padding: 8pt 0; }
        .amount { color: #115560; font-size: 16pt; font-weight: bold; }
        .note { font-size: 8pt; padding: 8pt 10pt; background: #f4f6f7; margin-top: 6pt; }
        footer { position: fixed; bottom: -22pt; left: 0; right: 0; color: #505b6b;
            border-top: .6pt solid #d6dce3; padding-top: 5pt; font-size: 7.5pt; }
    </style>
</head>
<body>
<footer>Учебный документ · Вымышленные реквизиты · Не для реальных платежей</footer>
<div class="header">
    <table>
        <tr>
            <td class="brand">Звено</td>
            <td class="training">Учебный счёт · Не для оплаты</td>
        </tr>
    </table>
</div>
<h1>Счёт № {{ $invoice->number }}</h1>
<div class="muted">Заявка №{{ $order->number }} &nbsp; / &nbsp; {{ $invoice->paymentStatus->label() }}</div>

<table class="parties">
    <tr>
        <td style="width: 42%">
            <div class="label">ПОСТАВЩИК</div>
            <b>{{ $supplier }}</b><br>
            Вымышленная организация<br>
            Банковские реквизиты не указаны
        </td>
        <td>
            <div class="label">ПЛАТЕЛЬЩИК</div>
            <b>{{ $order->payer->name }}</b><br>
            ИНН {{ $order->payer->inn }} &nbsp; КПП {{ $order->payer->kpp }}<br>
            {{ $order->payer->address }}<br>
            {{ $order->payer->email }}
        </td>
    </tr>
</table>

<table class="items">
    <thead>
        <tr>
            <th style="width: 4%">№</th>
            <th style="width: 57%">Товар поставщика</th>
            <th class="num" style="width: 10%">Кол-во</th>
            <th class="num" style="width: 13%">Цена, ₽</th>
            <th class="num" style="width: 16%">Сумма, ₽</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($invoice->lines as $line)
        <tr>
            <td class="muted">{{ $line->id }}</td>
            <td>
                {{ $line->offer->name }}
                <div class="meta">
                    {{ $line->offer->sku }}
                    @if ($line->offer->shippingEta)
                        · Отгрузка через {{ $line->offer->shippingEta }}
                    @endif
                </div>
            </td>
            <td class="num">{{ $line->quantity }} {{ $line->unit }}</td>
            <td class="num">{{ $money($line->offer->unitPriceKopecks) }}</td>
            <td class="num"><b>{{ $money($line->lineTotalKopecks) }}</b></td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="summary">
    <table>
        <tr>
            <td>Позиций в счёте &nbsp; <b>{{ count($invoice->lines) }} из {{ count($order->items) }}</b></td>
            <td class="num amount">Итого &nbsp; {{ $money($invoice->totalKopecks) }} ₽</td>
        </tr>
    </table>
    <div class="muted">Отдельное начисление НДС не предусмотрено.</div>
    @foreach ($order->excludedItems() as $item)
        <div class="note">
            <b>Вне счёта</b> &nbsp; №{{ $item->id }} · {{ $item->clientName }}, {{ $item->quantity }} {{ $item->unit }}<br>
            {{ $completed ? 'Товар не подобран. Позиция не вошла в согласованную сумму.' : 'Ожидает подбора. Итоговая сумма может измениться.' }}
        </div>
    @endforeach
</div>
</body>
</html>
