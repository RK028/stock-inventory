<?php $__env->startSection('title', 'Orders'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Orders</h1>
        <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New Order
        </a>
    </div>

    <?php echo $__env->make('partials.low-stock-alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="card shadow-sm">
        <div class="card-body border-bottom">
            <form method="GET" action="<?php echo e(route('orders.index')); ?>" class="row g-2">
                <div class="col-sm-8 col-md-6">
                    <input type="search" name="search" value="<?php echo e($search); ?>" class="form-control"
                           placeholder="Search by customer name or email">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i> Search
                    </button>
                    <?php if($search !== ''): ?>
                        <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-link">Clear</a>
                    <?php endif; ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-semibold">#<?php echo e($order->id); ?></td>
                        <td class="text-nowrap"><?php echo e($order->created_at->format('d M Y, h:i A')); ?></td>
                        <td>
                            <?php echo e($order->customer->name); ?>

                            <div class="small text-muted"><?php echo e($order->customer->email); ?></div>
                        </td>
                        <td class="text-center"><?php echo e($order->items_count); ?></td>
                        <td class="money"><?php echo e(number_format($order->subtotal, 2)); ?></td>
                        <td class="money"><?php echo e(number_format($order->tax_amount, 2)); ?></td>
                        <td class="money fw-semibold"><?php echo e(number_format($order->grand_total, 2)); ?></td>
                        <td><?php echo $__env->make('orders._status', ['status' => $order->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-outline-primary">View</a>
                                <a href="<?php echo e(route('orders.bill', $order)); ?>" class="btn btn-outline-secondary" target="_blank"
                                   title="Generate bill"><i class="bi bi-receipt"></i> Bill</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <?php if($search !== ''): ?>
                                No orders match "<?php echo e($search); ?>".
                            <?php else: ?>
                                No orders yet. <a href="<?php echo e(route('orders.create')); ?>">Create the first one</a>.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($orders->hasPages()): ?>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Showing <?php echo e($orders->firstItem()); ?>–<?php echo e($orders->lastItem()); ?> of <?php echo e($orders->total()); ?> orders
                </small>
                <?php echo e($orders->links()); ?>

            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User 11\Desktop\Mini_Task\store-inventory\resources\views/orders/index.blade.php ENDPATH**/ ?>