<?php ($rp = fn ($n) => 'Rp'.number_format($n, 0, ',', '.')); ?>
<?php ($items = $registration->budgetItems()->with('expenses')->get()); ?>
<section id="anggaran" class="card card-pad mt-5">
    <h2 class="card-title">Anggaran dan realisasi</h2>
    <p>Rencana <?php echo e($rp($items->sum('planned'))); ?>, terpakai <?php echo e($rp($items->sum(fn ($i) => $i->expenses->sum('amount')))); ?></p>
    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="mt-5">
            <b><?php echo e($item->name); ?></b>: <?php echo e($rp($item->expenses->sum('amount'))); ?> dari <?php echo e($rp($item->planned)); ?>

            <progress max="<?php echo e($item->planned); ?>" value="<?php echo e($item->expenses->sum('amount')); ?>" style="width:100%" aria-label="Pemakaian <?php echo e($item->name); ?>"></progress>
            <?php $__currentLoopData = $item->expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row"><?php echo e($e->spent_at); ?>, <?php echo e($rp($e->amount)); ?>

                    <a class="link" href="<?php echo e(route('competitions.expenses.receipt', $e)); ?>">Bukti</a>
                    <span class="badge"><?php echo e($e->verified_at ? 'Terverifikasi' : 'Menunggu verifikasi'); ?></span>
                    <?php if(! $e->verified_at && auth()->user()->role->value === 'admin'): ?>
                        <form method="post" action="<?php echo e(route('competitions.expenses.verify', $e)); ?>"><?php echo csrf_field(); ?><button class="btn btn-secondary btn-sm">Verifikasi</button></form>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($registration->user_id === auth()->id() && in_array($registration->status, ['IMPLEMENTATION', 'ACHIEVEMENT_PENDING', 'ACHIEVEMENT_VERIFIED'])): ?>
                <form class="row" method="post" enctype="multipart/form-data" action="<?php echo e(route('competitions.expenses.add', [$registration, $item])); ?>"><?php echo csrf_field(); ?>
                    <input class="input" type="number" name="amount" min="1" placeholder="Jumlah (Rp)" required>
                    <input class="input" type="date" name="spent_at" required aria-label="Tanggal belanja">
                    <input class="input" type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png" required aria-label="Bukti belanja">
                    <button class="btn btn-secondary">Catat belanja</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted">Belum ada pos anggaran.</p>
    <?php endif; ?>
    <?php if($editable): ?>
        <form class="row mt-5" method="post" action="<?php echo e(route('competitions.budget.add', $registration)); ?>"><?php echo csrf_field(); ?>
            <input class="input" name="name" placeholder="Nama pos anggaran" required>
            <input class="input" type="number" name="planned" min="1" placeholder="Rencana (Rp)" required>
            <button class="btn btn-primary">Tambah pos</button>
        </form>
    <?php endif; ?>
    <?php $__currentLoopData = ['name', 'planned', 'amount', 'spent_at', 'receipt']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $__errorArgs = [$f];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\competition-budget.blade.php ENDPATH**/ ?>