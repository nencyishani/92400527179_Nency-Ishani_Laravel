<?php $__env->startSection('title', 'Bookings'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-x anim-up">
  <div class="card-head"><h5>All Bookings</h5><a href="<?php echo e(route('admin.bookings.create')); ?>" class="btn btn-grad py-2 px-3"><i class="bi bi-plus-lg me-1"></i>Add Booking</a></div>
  <form class="filter-bar" method="GET">
    <select name="treatment_id" class="form-select"><option value="">All Treatments</option>
      <?php $__currentLoopData = $treatments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if(request('treatment_id') == $t->id): echo 'selected'; endif; ?>><?php echo e($t->treatment_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <select name="therapist_id" class="form-select"><option value="">All Therapists</option>
      <?php $__currentLoopData = $therapists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if(request('therapist_id') == $t->id): echo 'selected'; endif; ?>><?php echo e($t->therapist_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <select name="status" class="form-select"><option value="">All Status</option>
      <?php $__currentLoopData = \App\Models\Booking::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status') == $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
    <button class="btn btn-grad py-2 px-3"><i class="bi bi-funnel me-1"></i>Filter</button>
    <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-soft py-2 px-3">Reset</a>
  </form>
  <div class="card-body-x table-responsive">
    <table class="table-x">
      <thead><tr><th>#</th><th>Customer</th><th>Treatment</th><th>Therapist</th><th>Date & Time</th><th>Duration</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td><?php echo e($b->id); ?></td><td><?php echo e($b->user->name); ?></td><td><?php echo e($b->treatment->treatment_name); ?></td><td><?php echo e($b->therapist->therapist_name); ?></td>
            <td><?php echo e($b->booking_date->format('d M Y')); ?><br><small class="text-muted"><?php echo e(\Carbon\Carbon::parse($b->booking_time)->format('h:i A')); ?></small></td>
            <td><?php echo e($b->duration); ?> min</td><td><b>₹<?php echo e(number_format($b->price, 2)); ?></b></td>
            <td>
              <form method="POST" action="<?php echo e(route('admin.bookings.status', $b)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm s-<?php echo e($b->status); ?>" style="border-radius:30px;font-weight:600;min-width:125px;border:0">
                  <?php $__currentLoopData = \App\Models\Booking::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if($b->status == $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select></form></td>
            <td class="d-flex gap-2">
              <a class="btn-ico edit" href="<?php echo e(route('admin.bookings.edit', $b)); ?>"><i class="bi bi-pencil"></i></a>
              <form method="POST" action="<?php echo e(route('admin.bookings.destroy', $b)); ?>" onsubmit="return confirm('Delete this booking?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ico del"><i class="bi bi-trash"></i></button></form>
            </td></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="9"><div class="empty"><i class="bi bi-calendar-x"></i>No bookings match your filters</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
    <?php echo e($bookings->links('pagination::bootstrap-5')); ?>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>