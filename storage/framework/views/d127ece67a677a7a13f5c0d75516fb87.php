<?php $__env->startSection('title', 'Profile'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4">
  <div class="col-lg-4 anim-up">
    <div class="card-x text-center p-4">
      <div class="avatar mx-auto mb-3" style="width:90px;height:90px;font-size:2.2rem"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></div>
      <h5 class="fw-bold mb-0"><?php echo e($user->name); ?></h5>
      <div class="text-muted small mb-3"><?php echo e($user->email); ?></div>
      <span class="chip"><i class="bi bi-calendar-check"></i><?php echo e($user->bookings()->count()); ?> bookings</span>
    </div>
  </div>
  <div class="col-lg-8 anim-up d1">
    <div class="card-x"><div class="card-body-x">
      <form method="POST" action="<?php echo e(route('user.profile.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="row g-3">
          <?php $__currentLoopData = [['name','Full Name','text'],['email','Email','email'],['contact','Contact','tel']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n,$l,$t]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-<?php echo e($n === 'name' ? 12 : 6); ?>"><label class="form-label"><?php echo e($l); ?></label>
              <input type="<?php echo e($t); ?>" name="<?php echo e($n); ?>" class="form-control <?php $__errorArgs = [$n];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old($n, $user->$n)); ?>">
              <?php $__errorArgs = [$n];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-msg mt-1 ms-0"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <div class="col-md-6"><label class="form-label">New Password <small class="text-muted">(optional)</small></label>
            <input type="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-msg mt-1 ms-0"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
          <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
        </div>
        <button class="btn btn-grad px-4 mt-4"><i class="bi bi-check2-circle me-1"></i>Update Profile</button>
      </form>
    </div></div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/user/profile.blade.php ENDPATH**/ ?>