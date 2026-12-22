<section class="portals" aria-labelledby="portals-title">
    <h2 id="portals-title">Portal terkait</h2>
    <div class="portal-grid">
        <?php $__currentLoopData = config('portals'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $portal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="quick-access-card" href="<?php echo e($portal['url']); ?>" target="_blank" rel="noopener noreferrer">
                <strong><?php echo e($portal['name']); ?></strong>
                <span><?php echo e($portal['desc']); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\sistem-kemahasiswaan\resources\views/public/partials/portals.blade.php ENDPATH**/ ?>