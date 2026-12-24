<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bill {{ $billNumber }} · {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #eef0f3; }
        .bill { max-width: 820px; background: #fff; }
        .money { font-variant-numeric: tabular-nums; text-align: end; white-space: nowrap; }
        .bill-table th { font-size: .8rem; text-transform: uppercase; letter-spacing: .03em; color: #6c757d; }

        @media print {
            @page { size: A4; margin: 12mm; }
            body { background: #fff; }
            .bill { max-width: none; margin: 0 !important; box-shadow: none !important; border: 0 !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .table-light, .table-light > * { background-color: #f1f3f5 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

<div class="no-print container py-3 d-flex justify-content-between align-items-center" style="max-width: 820px">
    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to order
    </a>
    <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
        <i class="bi bi-printer"></i> Print / Save as PDF
    </button>
</div>

<div class="bill container border rounded shadow-sm p-4 p-md-5 mb-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div>
            <h1 class="h3 mb-1"><i class="bi bi-shop"></i> {{ config('app.name') }}</h1>
            <div class="text-muted small">Tax Invoice / Bill</div>
        </div>
        <div class="text-end">
            <div class="h5 mb-1">{{ $billNumber }}</div>
            <div class="small text-muted">Order #{{ $order->id }}</div>
            <div class="small text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</div>
        </div>
    </div>

    {{-- Customer + status --}}
    <div class="row mb-4">
        <div class="col-7">
            <div class="text-uppercase small text-muted fw-semibold mb-1">Billed to</div>
            <div class="fw-semibold">{{ $order->customer->name }}</div>
            <div>{{ $order->customer->email }}</div>
        </div>
        <div class="col-5 text-end">
            <div class="text-uppercase small text-muted fw-semibold mb-1">Status</div>
            <div class="text-capitalize">{{ $order->status }}</div>
        </div>
    </div>

    {{-- Items --}}
    <table class="table bill-table align-middle mb-4">
        <thead class="table-light">
        <tr>
            <th style="width: 40px">#</th>
            <th>Item</th>
            <th class="text-center">Qty</th>
            <th class="money">Rate</th>
            <th class="money">Amount</th>
            <th class="money">Tax</th>
            <th class="money">Total</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td class="text-muted">{{ $loop->iteration }}</td>
                <td>
                    {{ $item->product->name }}
                    <div class="small text-muted">{{ $item->product->code }}</div>
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="money">{{ number_format($item->unit_price, 2) }}</td>
                <td class="money">{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                <td class="money">
                    {{ number_format($item->tax_amount, 2) }}
                    <div class="small text-muted">@ {{ rtrim(rtrim(number_format($item->tax_percentage, 2), '0'), '.') }}%</div>
                </td>
                <td class="money fw-semibold">{{ number_format($item->line_total, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="row g-4">
        {{-- Tax summary by rate --}}
        <div class="col-md-6">
            <div class="text-uppercase small text-muted fw-semibold mb-2">Tax summary</div>
            <table class="table table-sm table-bordered bill-table mb-0">
                <thead class="table-light">
                <tr>
                    <th>Rate</th>
                    <th class="money">Taxable amount</th>
                    <th class="money">Tax</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($taxSummary as $row)
                    <tr>
                        <td>{{ rtrim(rtrim(number_format($row['rate'], 2), '0'), '.') }}%</td>
                        <td class="money">{{ number_format($row['taxable'], 2) }}</td>
                        <td class="money">{{ number_format($row['tax'], 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="col-md-6">
            <table class="table table-sm mb-0">
                <tr>
                    <td class="text-muted">Subtotal</td>
                    <td class="money">{{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Tax</td>
                    <td class="money">{{ number_format($order->tax_amount, 2) }}</td>
                </tr>
                <tr class="table-light">
                    <td class="fw-bold fs-5">Grand Total</td>
                    <td class="money fw-bold fs-5">{{ number_format($order->grand_total, 2) }}</td>
                </tr>
            </table>
            <div class="small text-muted text-end mt-1">
                {{ $order->items->sum('quantity') }} unit(s) across {{ $order->items->count() }} item(s)
            </div>
        </div>
    </div>

    <div class="border-top mt-5 pt-3 text-center small text-muted">
        Thank you for shopping with {{ config('app.name') }}.
        <br>This is a computer-generated bill and does not need a signature.
    </div>
</div>

</body>
</html>
