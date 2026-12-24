<?php $__env->startSection('title', 'Customers'); ?>
<?php $__env->startSection('content'); ?>
<div class="card-x anim-up">
  <div class="card-head"><h5>All Customers</h5>
    <form class="d-flex gap-2"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search name / email"><button class="btn btn-grad py-2"><i class="bi bi-search"></i></button></form>
  </div>
  <div class="card-body-x table-responsive">
    <table class="table-x">
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Contact</th><th>Bookings</th><th>Joined</th><th>Action</th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td><?php echo e($c->id); ?></td>
            <td><div class="d-flex align-items-center gap-2"><div class="avatar" style="width:34px;height:34px;font-size:.8rem"><?php echo e(strtoupper(substr($c->name,0,1))); ?></div><?php echo e($c->name); ?></div></td>
            <td><?php echo e($c->email); ?></td><td><?php echo e($c->contact); ?></td><td><span class="chip"><?php echo e($c->bookings_count); ?></span></td>
            <td><?php echo e($c->created_at->format('d M Y')); ?></td>
            <td><form method="POST" action="<?php echo e(route('admin.customers.destroy', $c)); ?>" onsubmit="return confirm('Delete this customer and all their bookings?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn-ico del"><i class="bi bi-trash"></i></button></form></td></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7"><div class="empty"><i class="bi bi-people"></i>No customers found</div></td></tr>
      <?php endif; ?>
      </tbody>
    </table>
    <?php echo e($customers->links('pagination::bootstrap-5')); ?>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>