<?php $__env->startSection('title', 'My Bookings'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-x anim-up">
  <div class="card-head"><h5>My Bookings</h5><a href="<?php echo e(route('user.bookings.create')); ?>" class="btn btn-grad py-2 px-3"><i class="bi bi-plus-lg me-1"></i>New Booking</a></div>
  <div class="card-body-x table-responsive">
    <table class="table-x">
      <thead><tr><th>#</th><th>Treatment</th><th>Therapist</th><th>Date & Time</th><th>Duration</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td><?php echo e($b->id); ?></td><td><b><?php echo e($b->treatment->treatment_name); ?></b></td><td><?php echo e($b->therapist->therapist_name); ?></td>
            <td><?php echo e($b->booking_date->format('d M Y')); ?><br><small class="text-muted"><?php echo e(\Carbon\Carbon::parse($b->booking_time)->format('h:i A')); ?></small></td>
            <td><?php echo e($b->duration); ?> min</td><td><b>₹<?php echo e(number_format($b->price, 2)); ?></b></td>
            <td><span class="badge-s s-<?php echo e($b->status); ?>"><?php echo e($b->status); ?></span></td>
            <td>
              <?php if($b->isEditable()): ?>
              <div class="d-flex gap-2">
                <a class="btn-ico edit" href="<?php echo e(route('user.bookings.edit', $b)); ?>" title="Edit"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="<?php echo e(route('user.bookings.destroy', $b)); ?>" onsubmit="return confirm('Cancel this booking?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                  <button class="btn-ico del" title="Cancel"><i class="bi bi-x-lg"></i></button></form>
              </div>
              <?php else: ?> <span class="text-muted small">—</span> <?php endif; ?>
            </td></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8"><div class="empty"><i class="bi bi-calendar-heart"></i>You have no bookings yet</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
    <?php echo e($bookings->links('pagination::bootstrap-5')); ?>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/user/bookings/index.blade.php ENDPATH**/ ?>