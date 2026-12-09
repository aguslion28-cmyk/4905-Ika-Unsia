<?php $__env->startSection('title','Kartu Alumni Digital'); ?>
<?php $__env->startSection('content'); ?>
<section class="panel page-panel card-page">
 <div class="panel-head no-print">
  <div>
   <h1>Kartu Alumni Digital</h1>
   <p class="card-sub">Data kartu diambil otomatis dari profil alumni Anda.</p>
  </div>
  <div class="actions">
   <a class="btn outline small" href="<?php echo e(route('profile.edit')); ?>">Edit Profil</a>
   <button type="button" class="btn cyan small" onclick="window.print()">Cetak Kartu</button>
  </div>
 </div>

 <div class="member-card" style="background-image:url('<?php echo e(asset('images/card-template.jpg')); ?>')">
  <?php if($profile?->photo): ?>
   <img class="member-card-photo" src="<?php echo e(asset('storage/'.$profile->photo)); ?>" alt="<?php echo e($user->name); ?>">
  <?php endif; ?>
  <div class="member-card-name"><?php echo e($user->name); ?></div>
  <div class="member-card-role"><?php echo e($profile?->program_studi ?: 'Program Studi belum diisi'); ?></div>
  <div class="member-card-number">Nomor Anggota : <?php echo e($profile?->nim ?: '-'); ?></div>
  <div class="member-card-address">Domisili : <?php echo e($profile?->domisili ?: '-'); ?></div>
 </div>

 <div class="card-meta no-print">
  <div class="list-item"><small>Nama</small><b><?php echo e($user->name); ?></b></div>
  <div class="list-item"><small>Nomor Anggota (NIM)</small><b><?php echo e($profile?->nim ?: '-'); ?></b></div>
  <div class="list-item"><small>Program Studi</small><b><?php echo e($profile?->program_studi ?: '-'); ?></b></div>
  <div class="list-item"><small>Alamat Domisili</small><b><?php echo e($profile?->domisili ?: '-'); ?></b></div>
 </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\4905BARJAS\Downloads\IKA_UNSIA_LARAVEL13_PHP84_STARTER\ika-unsia-laravel\resources\views/pages/card.blade.php ENDPATH**/ ?>