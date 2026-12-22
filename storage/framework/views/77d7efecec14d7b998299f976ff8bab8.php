<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title><?php echo e($submission->letterType->name); ?> — <?php echo e($submission->registration_number); ?></title>
<style>
    @page { margin: 42pt 56pt 62pt 56pt; }
    body { font-family: Helvetica, Arial, sans-serif; font-size: 11pt; color: #111; line-height: 1.5; }
    .kop { text-align: center; border-bottom: 3px double #10294f; padding-bottom: 8pt; }
    .kop .inst { font-size: 17pt; font-weight: bold; color: #10294f; letter-spacing: .5pt; }
    .kop .fac { font-size: 12.5pt; font-weight: bold; text-transform: uppercase; }
    .kop .prodi { font-size: 10pt; }
    .kop .addr { font-size: 8.5pt; color: #555; }
    h1 { text-align: center; font-size: 13pt; text-transform: uppercase; margin: 24pt 0 2pt; }
    .nomor { text-align: center; font-size: 10.5pt; margin-bottom: 20pt; }
    p { margin: 0 0 7pt; text-align: justify; }
    table.rows { border-collapse: collapse; margin: 0 0 3pt 14pt; }
    table.rows td { vertical-align: top; padding: 0 0 2pt; }
    table.rows td.l { width: 105pt; } table.rows td.c { width: 12pt; }
    .gap { height: 6pt; }
    .tgl { text-align: right; margin: 18pt 0 8pt; }
    table.sign { width: 100%; border-collapse: separate; border-spacing: 8pt 0; margin-left: -8pt; page-break-inside: avoid; }
    table.sign td.box { width: 50%; vertical-align: top; border: 1px solid #c9d2e6; background: #f6f8fd; padding: 8pt 10pt; }
    .sig-tag { font-size: 8pt; font-weight: bold; color: #10294f; text-transform: uppercase; letter-spacing: .4pt; }
    .sig-pos { font-size: 9pt; margin: 2pt 0 5pt; }
    .sig-name { font-size: 10.5pt; font-weight: bold; line-height: 1.25; }
    .sig-meta { font-size: 8.5pt; color: #444; line-height: 1.3; }
    .sig-code { font-size: 7.5pt; color: #777; margin-top: 5pt; }
    .pending { font-size: 9.5pt; color: #666; margin-top: 18pt; }
    .foot { position: fixed; left: 0; right: 0; bottom: -44pt; font-size: 7pt; color: #666; border-top: 1px solid #ccc; padding-top: 4pt; }
</style>
</head>
<body>
<div class="foot">
    <?php if($final): ?>
        Dokumen ini disetujui secara elektronik melalui sistem internal (bukan tanda tangan elektronik tersertifikasi PSrE). Verifikasi keaslian melalui QR Code.
    <?php else: ?>
        PRATINJAU — dokumen belum ditandatangani dan belum sah.
    <?php endif; ?>
    <br>Reg. <?php echo e($submission->registration_number); ?> · Revisi <?php echo e($submission->revision_no); ?>

</div>

<div class="kop">
    <div class="inst"><?php echo e($head['institution']); ?></div>
    <div class="fac"><?php echo e($submission->faculty->name); ?></div>
    <div class="prodi">Program Studi <?php echo e($submission->studyProgram->name); ?></div>
    <div class="addr"><?php echo e($head['address']); ?></div>
</div>

<h1><?php echo e($submission->letterType->name); ?></h1>
<div class="nomor">Nomor: <?php echo e($submission->letter_number ?: '(diberikan saat penandatanganan)'); ?></div>

<?php $__currentLoopData = $bodyLines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($line['type'] === 'row'): ?>
        <table class="rows"><tr><td class="l"><?php echo e($line['label']); ?></td><td class="c">:</td><td><?php echo e($line['text']); ?></td></tr></table>
    <?php elseif($line['type'] === 'gap'): ?>
        <div class="gap"></div>
    <?php else: ?>
        <p><?php echo e($line['text']); ?></p>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php if($signatures->isNotEmpty()): ?>
    <div class="tgl"><?php echo e($dateText); ?></div>
    <?php $__currentLoopData = $signatures->chunk(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <table class="sign"><tr>
            <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sig): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <td class="box">
                    <div class="sig-tag">Disetujui secara elektronik</div>
                    <div class="sig-pos"><?php echo e($sig->signer_position); ?></div>
                    <table><tr>
                        <?php if($sig->qr_uri): ?><td style="width:62pt;vertical-align:top"><img src="<?php echo e($sig->qr_uri); ?>" width="58" height="58" alt="QR"></td><?php endif; ?>
                        <td style="vertical-align:top">
                            <div class="sig-name"><?php echo e($sig->signer_name); ?></div>
                            <div class="sig-meta">
                                <?php if($sig->signer_identifier): ?>NIDN <?php echo e($sig->signer_identifier); ?><br><?php endif; ?>
                                <?php echo e($sig->signed_at->copy()->timezone($tz)->format('d/m/Y H:i')); ?> <?php echo e($tzLabel); ?>

                            </div>
                        </td>
                    </tr></table>
                    <div class="sig-code">Kode: <?php echo e(strtoupper(substr($sig->signature_hash, 0, 12))); ?></div>
                </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($row->count() === 1): ?><td style="width:50%"></td><?php endif; ?>
        </tr></table>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <div class="pending">Persetujuan elektronik akan ditambahkan setelah pejabat berwenang menyetujui surat ini.</div>
<?php endif; ?>
</body>
</html>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\surat\pdf\letter.blade.php ENDPATH**/ ?>