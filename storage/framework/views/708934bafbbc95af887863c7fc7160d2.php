<?php $__env->startSection('title', 'Treatments'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-x anim-up">
  <div class="card-head"><h5>Spa Treatments</h5><a href="<?php echo e(route('admin.treatments.create')); ?>" class="btn btn-grad py-2 px-3"><i class="bi bi-plus-lg me-1"></i>Add Treatment</a></div>
  <div class="card-body-x table-responsive">
    <table class="table-x">
      <thead><tr><th>#</th><th>Treatment</th><th>Description</th><th>Duration</th><th>Price</th><th>Action</th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $treatments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td><?php echo e($t->id); ?></td><td><b><?php echo e($t->treatment_name); ?></b></td><td class="text-muted"><?php echo e(\Illuminate\Support\Str::limit($t->description, 55)); ?></td>
            <td><span class="chip"><i class="bi bi-clock"></i><?php echo e($t->duration); ?> min</span></td><td><b>₹<?php echo e(number_format($t->price, 2)); ?></b></td>
            <td class="d-flex gap-2">
              <a class="btn-ico edit" href="<?php echo e(route('admin.treatments.edit', $t)); ?>"><i class="bi bi-pencil"></i></a>
              <form method="POST" action="<?php echo e(route('admin.treatments.destroy', $t)); ?>" onsubmit="return confirm('Delete this treatment?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-ico del"><i class="bi bi-trash"></i></button></form>
            </td></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6"><div class="empty"><i class="bi bi-droplet"></i>No treatments yet</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
    <?php echo e($treatments->links('pagination::bootstrap-5')); ?>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/admin/treatments/index.blade.php ENDPATH**/ ?>