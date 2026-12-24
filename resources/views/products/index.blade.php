@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Products</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Product
        </a>
    </div>

    @include('partials.low-stock-alert')

    <div class="card shadow-sm">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('products.index') }}" class="row g-2">
                <div class="col-sm-6 col-md-5">
                    <input type="search" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Search by name or code">
                </div>
                <div class="col-sm-4 col-md-3">
                    <select name="stock" class="form-select" aria-label="Stock filter">
                        <option value="" @selected($stock === '')>All stock levels</option>
                        <option value="low" @selected($stock === 'low')>Low stock (≤ {{ $threshold }})</option>
                        <option value="out" @selected($stock === 'out')>Out of stock</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i> Search
                    </button>
                    @if ($search !== '' || $stock !== '')
                        <a href="{{ route('products.index') }}" class="btn btn-link">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th class="money">Price</th>
                    <th class="money">Tax %</th>
                    <th class="money">Stock</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="font-monospace small">{{ $product->code }}</td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td class="money">{{ number_format($product->price, 2) }}</td>
                        <td class="money">{{ rtrim(rtrim(number_format((float) $product->tax_percentage, 2), '0'), '.') }}%</td>
                        <td class="money fw-semibold">{{ $product->stock_on_hand }}</td>
                        <td>
                            @if ($product->stock_on_hand <= 0)
                                <span class="badge text-bg-danger">Out of stock</span>
                            @elseif ($product->stock_on_hand <= $threshold)
                                <span class="badge text-bg-warning">Low stock</span>
                            @else
                                <span class="badge text-bg-success">In stock</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            @if ($search !== '' || $stock !== '')
                                No products match your filters.
                            @else
                                No products yet. <a href="{{ route('products.create') }}">Add the first one</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} products
                </small>
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
