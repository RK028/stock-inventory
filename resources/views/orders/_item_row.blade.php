{{--
    One order line. Used for rows re-filled from old input, and (with $index = '__INDEX__')
    as the template that JavaScript copies when "Add item" is clicked.
--}}
@php
    $productError = is_int($index) ? $errors->first("items.$index.product_id") : null;
    $quantityError = is_int($index) ? $errors->first("items.$index.quantity") : null;
    $selectedId = (string) ($item['product_id'] ?? '');
    $lowStockThreshold = \App\Models\Product::lowStockThreshold();
@endphp
<tr class="item-row">
    <td style="min-width: 260px">
        <select name="items[{{ $index }}][product_id]" class="form-select product-select {{ $productError ? 'is-invalid' : '' }}" required>
            <option value="">Select a product…</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}"
                        data-price="{{ $product->price }}"
                        data-tax="{{ $product->tax_percentage }}"
                        data-stock="{{ $product->stock_on_hand }}"
                        data-low-stock="{{ $product->stock_on_hand <= $lowStockThreshold ? 1 : 0 }}"
                        @selected($selectedId === (string) $product->id)
                        @disabled($product->stock_on_hand < 1 && $selectedId !== (string) $product->id)>
                    {{ $product->name }} ({{ $product->code }})@if ($product->stock_on_hand < 1) — out of stock @elseif ($product->stock_on_hand <= $lowStockThreshold) — low stock, only {{ $product->stock_on_hand }} left @endif
                </option>
            @endforeach
        </select>
        <div class="form-text stock-hint"></div>
        @if ($productError)
            <div class="invalid-feedback d-block">{{ $productError }}</div>
        @endif
    </td>
    <td style="width: 120px">
        <input type="number" name="items[{{ $index }}][quantity]" min="1" step="1"
               value="{{ $item['quantity'] ?? 1 }}"
               class="form-control quantity-input {{ $quantityError ? 'is-invalid' : '' }}" required>
        @if ($quantityError)
            <div class="invalid-feedback d-block">{{ $quantityError }}</div>
        @endif
    </td>
    <td class="money unit-price">—</td>
    <td class="money tax-cell">—</td>
    <td class="money line-total fw-semibold">—</td>
    <td class="text-end">
        <button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove item" aria-label="Remove item">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>
