<?php $__env->startSection('title', 'Treatment Details'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-x anim-up overflow-hidden" style="max-width:820px">
  <div class="thumb g-purple d-grid" style="height:170px;place-items:center;color:#fff;font-size:4rem"><i class="bi bi-flower1"></i></div>
  <div class="card-body-x">
    <h3 class="fw-bold"><?php echo e($treatment->treatment_name); ?></h3>
    <div class="d-flex gap-3 align-items-center my-3">
      <span class="chip"><i class="bi bi-clock"></i><?php echo e($treatment->duration); ?> minutes</span>
      <span class="price">₹<?php echo e(number_format($treatment->price, 2)); ?></span>
    </div>
    <p class="text-muted"><?php echo e($treatment->description ?: 'No description available.'); ?></p>
    <a href="<?php echo e(route('user.bookings.create', ['treatment_id' => $treatment->id])); ?>" class="btn btn-grad px-4"><i class="bi bi-calendar-plus me-1"></i>Book this treatment</a>
    <a href="<?php echo e(route('user.home')); ?>" class="btn btn-soft px-4 py-2 ms-2">Back</a>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/user/treatment.blade.php ENDPATH**/ ?>