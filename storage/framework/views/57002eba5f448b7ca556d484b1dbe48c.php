<?php
    $statusClass = match ($status) {
        'pending' => 'text-bg-warning',
        'completed', 'confirmed' => 'text-bg-success',
        'cancelled' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
?>
<span class="badge <?php echo e($statusClass); ?> text-capitalize"><?php echo e($status); ?></span>
<?php /**PATH C:\Users\User 11\Desktop\Mini_Task\store-inventory\resources\views/orders/_status.blade.php ENDPATH**/ ?>