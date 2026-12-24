
<?php if($lowStockProducts->isNotEmpty()): ?>
    <?php
        $outOfStock = $lowStockProducts->where('stock_on_hand', '<=', 0);
        $runningLow = $lowStockProducts->where('stock_on_hand', '>', 0);
    ?>
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <strong>Low stock alert:</strong>
            <span>
                <?php echo e($lowStockProducts->count()); ?> <?php echo e(Str::plural('product', $lowStockProducts->count())); ?>

                at or below <?php echo e($lowStockThreshold); ?> units
                <?php if($outOfStock->isNotEmpty()): ?>
                    (<?php echo e($outOfStock->count()); ?> out of stock)
                <?php endif; ?>
            </span>
            <a class="alert-link small ms-1" data-bs-toggle="collapse" href="#low-stock-list" role="button"
               aria-expanded="false" aria-controls="low-stock-list">Show products</a>
        </div>

        <div class="collapse" id="low-stock-list">
            <div class="d-flex flex-wrap gap-2 mt-3">
                <?php $__currentLoopData = $outOfStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="badge text-bg-danger fw-normal fs-6">
                        <?php echo e($product->name); ?> <span class="opacity-75">(<?php echo e($product->code); ?>)</span> · Out of stock
                    </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $runningLow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="badge text-bg-light border border-warning text-dark fw-normal fs-6">
                        <?php echo e($product->name); ?> <span class="text-muted">(<?php echo e($product->code); ?>)</span> ·
                        <strong><?php echo e($product->stock_on_hand); ?></strong> left
                    </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\User 11\Desktop\Mini_Task\store-inventory\resources\views/partials/low-stock-alert.blade.php ENDPATH**/ ?>