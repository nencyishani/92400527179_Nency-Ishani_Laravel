<?php $__env->startSection('title', 'Therapists'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-x anim-up">
  <div class="card-head"><h5>Therapists</h5><a href="<?php echo e(route('admin.therapists.create')); ?>" class="btn btn-grad py-2 px-3"><i class="bi bi-plus-lg me-1"></i>Add Therapist</a></div>
  <div class="card-body-x table-responsive">
    <table class="table-x">
      <thead><tr><th>#</th><th>Name</th><th>Contact</th><th>Specialization</th><th>Action</th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $therapists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td><?php echo e($t->id); ?></td>
            <td><div class="d-flex align-items-center gap-2"><div class="avatar" style="width:34px;height:34px;font-size:.8rem"><?php echo e(strtoupper(substr($t->therapist_name,0,1))); ?></div><b><?php echo e($t->therapist_name); ?></b></div></td>
            <td><?php echo e($t->contact); ?></td><td><span class="chip"><?php echo e($t->specialization); ?></span></td>
            <td class="d-flex gap-2">
              <a class="btn-ico edit" href="<?php echo e(route('admin.therapists.edit', $t)); ?>"><i class="bi bi-pencil"></i></a>
              <form method="POST" action="<?php echo e(route('admin.therapists.destroy', $t)); ?>" onsubmit="return confirm('Delete this therapist?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ico del"><i class="bi bi-trash"></i></button></form>
            </td></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5"><div class="empty"><i class="bi bi-person-heart"></i>No therapists yet</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
    <?php echo e($therapists->links('pagination::bootstrap-5')); ?>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/admin/therapists/index.blade.php ENDPATH**/ ?>