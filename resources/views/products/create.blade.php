@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <div class="mb-3">
        <a href="{{ route('products.index') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left"></i> Back to products
        </a>
        <h1 class="h3 mb-0 mt-1">Add Product</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle"></i> The product could not be saved:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" novalidate>
        @csrf

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="form-label">Product name</label>
                        <input type="text" id="name" name="name" maxlength="255" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="code" class="form-label">Code</label>
                        <input type="text" id="code" name="code" maxlength="50" value="{{ old('code') }}"
                               class="form-control text-uppercase @error('code') is-invalid @enderror"
                               placeholder="PRD-00013" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Must be unique. Letters, numbers, - and _.</div>
                    </div>

                    <div class="col-sm-4">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" id="price" name="price" min="0" step="0.01" value="{{ old('price') }}"
                               class="form-control text-end @error('price') is-invalid @enderror" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-4">
                        <label for="tax_percentage" class="form-label">Tax %</label>
                        <input type="number" id="tax_percentage" name="tax_percentage" min="0" max="100" step="0.01"
                               value="{{ old('tax_percentage', 0) }}" list="tax-rates"
                               class="form-control text-end @error('tax_percentage') is-invalid @enderror" required>
                        <datalist id="tax-rates">
                            @foreach ([0, 5, 12, 18, 28] as $rate)
                                <option value="{{ $rate }}"></option>
                            @endforeach
                        </datalist>
                        @error('tax_percentage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-4">
                        <label for="stock_on_hand" class="form-label">Opening stock</label>
                        <input type="number" id="stock_on_hand" name="stock_on_hand" min="0" step="1"
                               value="{{ old('stock_on_hand', 0) }}"
                               class="form-control text-end @error('stock_on_hand') is-invalid @enderror" required>
                        @error('stock_on_hand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Saved as a stock "in" movement.</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white">
                <span class="text-muted small">Price incl. tax:</span>
                <span class="fw-semibold money" id="price-with-tax">0.00</span>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        const price = document.getElementById('price');
        const tax = document.getElementById('tax_percentage');
        const out = document.getElementById('price-with-tax');

        function update() {
            const p = parseFloat(price.value) || 0;
            const t = parseFloat(tax.value) || 0;
            out.textContent = (p + Math.round(p * t) / 100).toFixed(2);
        }

        price.addEventListener('input', update);
        tax.addEventListener('input', update);
        update();
    })();
</script>
@endpush
