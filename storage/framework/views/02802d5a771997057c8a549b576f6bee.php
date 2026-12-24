<?php $__env->startSection('title', $booking->exists ? 'Edit Booking' : 'Book Treatment'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-x anim-up" style="max-width:780px">
  <div class="card-body-x">
    <form method="POST" action="<?php echo e($booking->exists ? route('user.bookings.update', $booking) : route('user.bookings.store')); ?>">
      <?php echo csrf_field(); ?> <?php if($booking->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Treatment</label>
          <select name="treatment_id" id="treatment" class="form-select <?php $__errorArgs = ['treatment_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><option value="">Select treatment</option>
            <?php $__currentLoopData = $treatments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" data-info="<?php echo e($t->duration); ?> min • ₹<?php echo e(number_format($t->price, 2)); ?>" <?php if(old('treatment_id', $booking->treatment_id) == $t->id): echo 'selected'; endif; ?>><?php echo e($t->treatment_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
          <?php $__errorArgs = ['treatment_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-msg mt-1 ms-0"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          <div class="chip mt-2" id="info" style="display:none"></div></div>
        <div class="col-md-6"><label class="form-label">Therapist</label>
          <select name="therapist_id" class="form-select <?php $__errorArgs = ['therapist_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><option value="">Select therapist</option>
            <?php $__currentLoopData = $therapists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if(old('therapist_id', $booking->therapist_id) == $t->id): echo 'selected'; endif; ?>><?php echo e($t->therapist_name); ?> — <?php echo e($t->specialization); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
          <?php $__errorArgs = ['therapist_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-msg mt-1 ms-0"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <div class="col-md-6"><label class="form-label">Date</label>
          <input type="date" name="booking_date" min="<?php echo e(date('Y-m-d')); ?>" class="form-control <?php $__errorArgs = ['booking_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('booking_date', optional($booking->booking_date)->format('Y-m-d'))); ?>">
          <?php $__errorArgs = ['booking_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-msg mt-1 ms-0"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <div class="col-md-6"><label class="form-label">Time</label>
          <input type="time" name="booking_time" class="form-control <?php $__errorArgs = ['booking_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('booking_time', $booking->booking_time ? substr($booking->booking_time, 0, 5) : '')); ?>">
          <?php $__errorArgs = ['booking_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-msg mt-1 ms-0"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
      </div>
      <div class="mt-4">
        <button class="btn btn-grad px-4"><i class="bi bi-check2-circle me-1"></i><?php echo e($booking->exists ? 'Update Booking' : 'Confirm Booking'); ?></button>
        <a href="<?php echo e(route('user.bookings.index')); ?>" class="btn btn-soft px-4 py-2 ms-2">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php $__env->startPush('scripts'); ?>
<script>
  const tr = document.getElementById('treatment'), info = document.getElementById('info');
  const show = () => { const d = tr.selectedOptions[0]?.dataset.info; info.style.display = d ? 'inline-flex' : 'none'; info.textContent = d || ''; };
  tr.addEventListener('change', show); show();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/user/bookings/form.blade.php ENDPATH**/ ?>