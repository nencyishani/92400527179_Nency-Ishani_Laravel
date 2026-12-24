<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4 mb-4">
  <?php $__currentLoopData = [['Total Bookings',$stats['bookings'],'bi-calendar2-check','g-purple'],['Customers',$stats['customers'],'bi-people','g-pink'],['Treatments',$stats['treatments'],'bi-droplet-half','g-teal'],['Therapists',$stats['therapists'],'bi-person-heart','g-orange']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$l,$n,$i,$g]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-xl-3 anim-up d<?php echo e($k+1); ?>">
      <div class="stat <?php echo e($g); ?>"><i class="bi <?php echo e($i); ?>"></i><div class="num"><?php echo e($n); ?></div><div class="lbl"><?php echo e($l); ?></div></div>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-4">
  <div class="col-lg-8 anim-up d2">
    <div class="card-x">
      <div class="card-head"><h5>Recent Bookings</h5><a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-soft btn-sm px-3">View all</a></div>
      <div class="card-body-x table-responsive">
        <table class="table-x">
          <thead><tr><th>Customer</th><th>Treatment</th><th>Therapist</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td><?php echo e($b->user->name); ?></td><td><?php echo e($b->treatment->treatment_name); ?></td><td><?php echo e($b->therapist->therapist_name); ?></td>
                <td><?php echo e($b->booking_date->format('d M Y')); ?></td><td><span class="badge-s s-<?php echo e($b->status); ?>"><?php echo e($b->status); ?></span></td></tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5"><div class="empty"><i class="bi bi-inbox"></i>No bookings yet</div></td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4 anim-up d3">
    <div class="card-x mb-4">
      <div class="card-head"><h5>Booking Status</h5></div>
      <div class="card-body-x">
        <?php $__currentLoopData = \App\Models\Booking::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $c = $statusCounts[$s] ?? 0; $pct = $stats['bookings'] ? round($c / $stats['bookings'] * 100) : 0; ?>
          <div class="mb-3">
            <div class="d-flex justify-content-between small mb-1"><span class="badge-s s-<?php echo e($s); ?>"><?php echo e($s); ?></span><b><?php echo e($c); ?></b></div>
            <div class="progress" style="height:8px;border-radius:10px"><div class="progress-bar" style="width:<?php echo e($pct); ?>%;background:var(--grad);border-radius:10px"></div></div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <div class="stat g-teal"><i class="bi bi-currency-rupee"></i><div class="num">₹<?php echo e(number_format($revenue, 2)); ?></div><div class="lbl">Revenue (Completed)</div></div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\SpaBooking\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>