{{--
    Low stock alert. $lowStockProducts and $lowStockThreshold are provided by a view composer
    (see AppServiceProvider), so any page can simply @include('partials.low-stock-alert').
--}}
@if ($lowStockProducts->isNotEmpty())
    @php
        $outOfStock = $lowStockProducts->where('stock_on_hand', '<=', 0);
        $runningLow = $lowStockProducts->where('stock_on_hand', '>', 0);
    @endphp
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <strong>Low stock alert:</strong>
            <span>
                {{ $lowStockProducts->count() }} {{ Str::plural('product', $lowStockProducts->count()) }}
                at or below {{ $lowStockThreshold }} units
                @if ($outOfStock->isNotEmpty())
                    ({{ $outOfStock->count() }} out of stock)
                @endif
            </span>
            <a class="alert-link small ms-1" data-bs-toggle="collapse" href="#low-stock-list" role="button"
               aria-expanded="false" aria-controls="low-stock-list">Show products</a>
        </div>

        <div class="collapse" id="low-stock-list">
            <div class="d-flex flex-wrap gap-2 mt-3">
                @foreach ($outOfStock as $product)
                    <span class="badge text-bg-danger fw-normal fs-6">
                        {{ $product->name }} <span class="opacity-75">({{ $product->code }})</span> · Out of stock
                    </span>
                @endforeach
                @foreach ($runningLow as $product)
                    <span class="badge text-bg-light border border-warning text-dark fw-normal fs-6">
                        {{ $product->name }} <span class="text-muted">({{ $product->code }})</span> ·
                        <strong>{{ $product->stock_on_hand }}</strong> left
                    </span>
                @endforeach
            </div>
        </div>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
