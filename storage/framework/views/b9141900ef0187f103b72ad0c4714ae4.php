<?php $__env->startSection('title', "Order #{$order->id}"); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <a href="<?php echo e(route('orders.index')); ?>" class="text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Back to orders
            </a>
            <h1 class="h3 mb-0 mt-1">
                Order #<?php echo e($order->id); ?>

                <?php echo $__env->make('orders._status', ['status' => $order->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('orders.bill', $order)); ?>" class="btn btn-success" target="_blank">
                <i class="bi bi-receipt"></i> Generate Bill
            </a>
            <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New Order
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Customer</div>
                <div class="card-body">
                    <div class="fw-semibold"><?php echo e($order->customer->name); ?></div>
                    <div class="text-muted"><?php echo e($order->customer->email); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Order details</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5 fw-normal text-muted">Placed on</dt>
                        <dd class="col-7"><?php echo e($order->created_at->format('d M Y, h:i A')); ?></dd>
                        <dt class="col-5 fw-normal text-muted">Items</dt>
                        <dd class="col-7 mb-0"><?php echo e($order->items->count()); ?> product(s), <?php echo e($order->items->sum('quantity')); ?> unit(s)</dd>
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
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <?php echo e($item->product->name); ?>

                            <div class="small text-muted"><?php echo e($item->product->code); ?></div>
                        </td>
                        <td class="text-center"><?php echo e($item->quantity); ?></td>
                        <td class="money"><?php echo e(number_format($item->unit_price, 2)); ?></td>
                        <td class="money"><?php echo e(number_format($item->unit_price * $item->quantity, 2)); ?></td>
                        <td class="money">
                            <?php echo e(number_format($item->tax_amount, 2)); ?>

                            <div class="small text-muted"><?php echo e(rtrim(rtrim(number_format($item->tax_percentage, 2), '0'), '.')); ?>%</div>
                        </td>
                        <td class="money fw-semibold"><?php echo e(number_format($item->line_total, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="5" class="text-end text-muted">Subtotal</td>
                    <td class="money"><?php echo e(number_format($order->subtotal, 2)); ?></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-end text-muted">Tax</td>
                    <td class="money"><?php echo e(number_format($order->tax_amount, 2)); ?></td>
                </tr>
                <tr class="table-light">
                    <td colspan="5" class="text-end fw-semibold">Grand Total</td>
                    <td class="money fw-bold fs-5"><?php echo e(number_format($order->grand_total, 2)); ?></td>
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
                <?php $__empty_1 = true; $__currentLoopData = $order->stockMovements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($movement->product->name); ?> <span class="text-muted small">(<?php echo e($movement->product->code); ?>)</span></td>
                        <td>
                            <span class="badge <?php echo e($movement->movement_type === 'out' ? 'text-bg-danger' : 'text-bg-success'); ?> text-uppercase">
                                <?php echo e($movement->movement_type); ?>

                            </span>
                        </td>
                        <td class="text-center"><?php echo e($movement->quantity); ?></td>
                        <td class="text-center"><?php echo e($movement->stock_before); ?></td>
                        <td class="text-center"><?php echo e($movement->stock_after); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No stock movements recorded.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User 11\Desktop\Mini_Task\store-inventory\resources\views/orders/show.blade.php ENDPATH**/ ?>