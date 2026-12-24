@extends('layouts.app')

@section('title', "Order #{$order->id}")

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="{{ route('orders.index') }}" class="text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Back to orders
            </a>
            <h1 class="h3 mb-0 mt-1">
                Order #{{ $order->id }}
                @include('orders._status', ['status' => $order->status])
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('orders.bill', $order) }}" class="btn btn-success" target="_blank">
                <i class="bi bi-receipt"></i> Generate Bill
            </a>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New Order
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Customer</div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $order->customer->name }}</div>
                    <div class="text-muted">{{ $order->customer->email }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Order details</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5 fw-normal text-muted">Placed on</dt>
                        <dd class="col-7">{{ $order->created_at->format('d M Y, h:i A') }}</dd>
                        <dt class="col-5 fw-normal text-muted">Items</dt>
                        <dd class="col-7 mb-0">{{ $order->items->count() }} product(s), {{ $order->items->sum('quantity') }} unit(s)</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">Items</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th class="text-center">Qty</th>
                    <th class="money">Unit Price</th>
                    <th class="money">Amount</th>
                    <th class="money">Tax</th>
                    <th class="money">Line Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>
                            {{ $item->product->name }}
                            <div class="small text-muted">{{ $item->product->code }}</div>
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="money">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="money">{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                        <td class="money">
                            {{ number_format($item->tax_amount, 2) }}
                            <div class="small text-muted">{{ rtrim(rtrim(number_format($item->tax_percentage, 2), '0'), '.') }}%</div>
                        </td>
                        <td class="money fw-semibold">{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="5" class="text-end text-muted">Subtotal</td>
                    <td class="money">{{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="5" class="text-end text-muted">Tax</td>
                    <td class="money">{{ number_format($order->tax_amount, 2) }}</td>
                </tr>
                <tr class="table-light">
                    <td colspan="5" class="text-end fw-semibold">Grand Total</td>
                    <td class="money fw-bold fs-5">{{ number_format($order->grand_total, 2) }}</td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white fw-semibold">Stock movements</div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Type</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Stock before</th>
                    <th class="text-center">Stock after</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($order->stockMovements as $movement)
                    <tr>
                        <td>{{ $movement->product->name }} <span class="text-muted small">({{ $movement->product->code }})</span></td>
                        <td>
                            <span class="badge {{ $movement->movement_type === 'out' ? 'text-bg-danger' : 'text-bg-success' }} text-uppercase">
                                {{ $movement->movement_type }}
                            </span>
                        </td>
                        <td class="text-center">{{ $movement->quantity }}</td>
                        <td class="text-center">{{ $movement->stock_before }}</td>
                        <td class="text-center">{{ $movement->stock_after }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No stock movements recorded.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
