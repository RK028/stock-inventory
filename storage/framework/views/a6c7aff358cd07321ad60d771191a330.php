<?php $__env->startSection('title', 'New Order'); ?>

<?php
    // Re-fill rows after a failed submit; otherwise start with one empty row.
    $oldItems = old('items', [['product_id' => '', 'quantity' => 1]]);
?>

<?php $__env->startSection('content'); ?>
    <div class="mb-3">
        <a href="<?php echo e(route('orders.index')); ?>" class="text-decoration-none small">
            <i class="bi bi-arrow-left"></i> Back to orders
        </a>
        <h1 class="h3 mb-0 mt-1">New Order</h1>
    </div>

    <?php echo $__env->make('partials.low-stock-alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle"></i> The order could not be saved:</div>
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('orders.store')); ?>" id="order-form" novalidate>
        <?php echo csrf_field(); ?>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Customer</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="customer_name" class="form-label">Name</label>
                        <input type="text" id="customer_name" name="customer_name" maxlength="255"
                               value="<?php echo e(old('customer_name')); ?>"
                               class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-md-6">
                        <label for="customer_email" class="form-label">Email</label>
                        <input type="email" id="customer_email" name="customer_email" maxlength="255"
                               value="<?php echo e(old('customer_email')); ?>"
                               class="form-control <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="form-text">An existing customer with this email will be reused.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Items</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="add-row">
                    <i class="bi bi-plus-lg"></i> Add item
                </button>
            </div>

            <?php $__errorArgs = ['items'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="alert alert-danger rounded-0 mb-0 py-2"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th class="money">Unit Price</th>
                        <th class="money">Tax</th>
                        <th class="money">Line Total</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody id="item-rows">
                    <?php $__currentLoopData = $oldItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('orders._item_row', ['index' => (int) $index, 'item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="4" class="text-end text-muted">Subtotal</td>
                        <td class="money" id="summary-subtotal">0.00</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end text-muted">Tax</td>
                        <td class="money" id="summary-tax">0.00</td>
                        <td></td>
                    </tr>
                    <tr class="table-light">
                        <td colspan="4" class="text-end fw-semibold">Grand Total</td>
                        <td class="money fw-bold fs-5" id="summary-total">0.00</td>
                        <td></td>
                    </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer bg-white small text-muted">
                Totals shown here are a preview. Final prices, tax and stock are checked again when the order is saved.
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Place Order
            </button>
        </div>
    </form>

    <template id="item-row-template">
        <?php echo $__env->make('orders._item_row', ['index' => '__INDEX__', 'item' => []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </template>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const rows = document.getElementById('item-rows');
    const template = document.getElementById('item-row-template');
    // Continue numbering after the highest existing row index, so names never collide.
    let nextIndex = <?php echo e(count($oldItems) ? max(array_map('intval', array_keys($oldItems))) + 1 : 0); ?>;

    const format = (n) => n.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const round2 = (n) => Math.round((n + Number.EPSILON) * 100) / 100;

    function recalc() {
        let subtotal = 0, tax = 0;

        rows.querySelectorAll('.item-row').forEach((row) => {
            const option = row.querySelector('.product-select').selectedOptions[0];
            const qtyInput = row.querySelector('.quantity-input');
            const hint = row.querySelector('.stock-hint');
            const qty = Math.max(parseInt(qtyInput.value, 10) || 0, 0);

            if (!option || !option.value) {
                row.querySelector('.unit-price').textContent = '—';
                row.querySelector('.tax-cell').textContent = '—';
                row.querySelector('.line-total').textContent = '—';
                hint.textContent = '';
                hint.classList.remove('text-danger', 'text-warning-emphasis', 'fw-semibold');
                qtyInput.removeAttribute('max');
                return;
            }

            const price = parseFloat(option.dataset.price);
            const taxPct = parseFloat(option.dataset.tax);
            const stock = parseInt(option.dataset.stock, 10);

            const amount = round2(price * qty);
            const lineTax = round2(amount * taxPct / 100);

            row.querySelector('.unit-price').textContent = format(price);
            row.querySelector('.tax-cell').textContent = format(lineTax) + ' (' + taxPct + '%)';
            row.querySelector('.line-total').textContent = format(round2(amount + lineTax));

            qtyInput.max = stock;
            const isLow = option.dataset.lowStock === '1';
            const tooMany = qty > stock;
            hint.innerHTML = tooMany
                ? '<i class="bi bi-x-circle"></i> Only ' + stock + ' in stock'
                : (isLow ? '<i class="bi bi-exclamation-triangle"></i> Low stock: only ' + stock + ' left'
                         : 'In stock: ' + stock);
            hint.classList.toggle('text-danger', tooMany);
            hint.classList.toggle('text-warning-emphasis', isLow && !tooMany);
            hint.classList.toggle('fw-semibold', isLow || tooMany);

            subtotal += amount;
            tax += lineTax;
        });

        document.getElementById('summary-subtotal').textContent = format(round2(subtotal));
        document.getElementById('summary-tax').textContent = format(round2(tax));
        document.getElementById('summary-total').textContent = format(round2(subtotal + tax));

        // Always keep at least one row; hide its delete button when it is the only one.
        const all = rows.querySelectorAll('.item-row');
        all.forEach((row) => row.querySelector('.remove-row').disabled = all.length === 1);
    }

    document.getElementById('add-row').addEventListener('click', () => {
        const html = template.innerHTML.replaceAll('__INDEX__', nextIndex++);
        rows.insertAdjacentHTML('beforeend', html);
        recalc();
    });

    rows.addEventListener('click', (event) => {
        const button = event.target.closest('.remove-row');
        if (button && rows.querySelectorAll('.item-row').length > 1) {
            button.closest('.item-row').remove();
            recalc();
        }
    });

    rows.addEventListener('change', recalc);
    rows.addEventListener('input', recalc);

    recalc();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User 11\Desktop\Mini_Task\store-inventory\resources\views/orders/create.blade.php ENDPATH**/ ?>