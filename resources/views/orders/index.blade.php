@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Orders</h1>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New Order
        </a>
    </div>

    @include('partials.low-stock-alert')

    <div class="card shadow-sm">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-2">
                <div class="col-sm-8 col-md-6">
                    <input type="search" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Search by customer name or email">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i> Search
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('orders.index') }}" class="btn btn-link">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th class="text-center">Items</th>
                    <th class="money">Subtotal</th>
                    <th class="money">Tax</th>
                    <th class="money">Grand Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-semibold">#{{ $order->id }}</td>
                        <td class="text-nowrap">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            {{ $order->customer->name }}
                            <div class="small text-muted">{{ $order->customer->email }}</div>
                        </td>
                        <td class="text-center">{{ $order->items_count }}</td>
                        <td class="money">{{ number_format($order->subtotal, 2) }}</td>
                        <td class="money">{{ number_format($order->tax_amount, 2) }}</td>
                        <td class="money fw-semibold">{{ number_format($order->grand_total, 2) }}</td>
                        <td>@include('orders._status', ['status' => $order->status])</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary">View</a>
                                <a href="{{ route('orders.bill', $order) }}" class="btn btn-outline-secondary" target="_blank"
                                   title="Generate bill"><i class="bi bi-receipt"></i> Bill</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            @if ($search !== '')
                                No orders match "{{ $search }}".
                            @else
                                No orders yet. <a href="{{ route('orders.create') }}">Create the first one</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders
                </small>
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
