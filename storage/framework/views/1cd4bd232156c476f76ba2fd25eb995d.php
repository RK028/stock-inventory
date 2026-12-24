
<?php
    $productError = is_int($index) ? $errors->first("items.$index.product_id") : null;
    $quantityError = is_int($index) ? $errors->first("items.$index.quantity") : null;
    $selectedId = (string) ($item['product_id'] ?? '');
    $lowStockThreshold = \App\Models\Product::lowStockThreshold();
?>
<tr class="item-row">
    <td style="min-width: 260px">
        <select name="items[<?php echo e($index); ?>][product_id]" class="form-select product-select <?php echo e($productError ? 'is-invalid' : ''); ?>" required>
            <option value="">Select a product…</option>
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($product->id); ?>"
                        data-price="<?php echo e($product->price); ?>"
                        data-tax="<?php echo e($product->tax_percentage); ?>"
                        data-stock="<?php echo e($product->stock_on_hand); ?>"
                        data-low-stock="<?php echo e($product->stock_on_hand <= $lowStockThreshold ? 1 : 0); ?>"
                        <?php if($selectedId === (string) $product->id): echo 'selected'; endif; ?>
                        <?php if($product->stock_on_hand < 1 && $selectedId !== (string) $product->id): echo 'disabled'; endif; ?>>
                    <?php echo e($product->name); ?> (<?php echo e($product->code); ?>)<?php if($product->stock_on_hand < 1): ?> — out of stock <?php elseif($product->stock_on_hand <= $lowStockThreshold): ?> — low stock, only <?php echo e($product->stock_on_hand); ?> left <?php endif; ?>
                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <div class="form-text stock-hint"></div>
        <?php if($productError): ?>
            <div class="invalid-feedback d-block"><?php echo e($productError); ?></div>
        <?php endif; ?>
    </td>
    <td style="width: 120px">
        <input type="number" name="items[<?php echo e($index); ?>][quantity]" min="1" step="1"
               value="<?php echo e($item['quantity'] ?? 1); ?>"
               class="form-control quantity-input <?php echo e($quantityError ? 'is-invalid' : ''); ?>" required>
        <?php if($quantityError): ?>
            <div class="invalid-feedback d-block"><?php echo e($quantityError); ?></div>
        <?php endif; ?>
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
<?php /**PATH C:\Users\User 11\Desktop\Mini_Task\store-inventory\resources\views/orders/_item_row.blade.php ENDPATH**/ ?>