<?php $__env->startSection('title','Pengaturan Website'); ?>
<?php $__env->startSection('breadcrumb'); ?>
<?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => [['label'=>'CMS Direktorat'],['label'=>'Pengaturan Website']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label'=>'CMS Direktorat'],['label'=>'Pengaturan Website']])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $attributes = $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $component = $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Pengaturan Website','description' => 'Kelola identitas, profil, visi, misi, kontak, dan logo situs.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengaturan Website','description' => 'Kelola identitas, profil, visi, misi, kontak, dan logo situs.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<form class="surface-card cms-form" method="post" action="<?php echo e(route('operator.settings.update')); ?>" enctype="multipart/form-data">
<?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<div class="field-grid">
<label>Nama Direktoral<input class="input" name="site_name" value="<?php echo e($settings['site_name'] ?? ''); ?>"></label>
<label>Deskripsi Situs<textarea class="input" name="site_description"><?php echo e($settings['site_description'] ?? ''); ?></textarea></label>
<label>Deskripsi Profil<textarea class="input" name="profile_description" rows="5"><?php echo e($settings['profile_description'] ?? ''); ?></textarea></label>
<label>Visi<textarea class="input" name="vision" rows="4"><?php echo e($settings['vision'] ?? ''); ?></textarea></label>
<label>Misi<textarea class="input" name="mission" rows="7"><?php echo e($settings['mission'] ?? ''); ?></textarea></label>
<label>Motto<input class="input" name="motto" value="<?php echo e($settings['motto'] ?? ''); ?>"></label>
<label>Alamat<textarea class="input" name="address" rows="3"><?php echo e($settings['address'] ?? ''); ?></textarea></label>
<label>Email<input class="input" type="email" name="contact_email" value="<?php echo e($settings['contact_email'] ?? ''); ?>"></label>
<label>Telepon<input class="input" name="contact_phone" value="<?php echo e($settings['contact_phone'] ?? ''); ?>"></label>
<label>Media Sosial<textarea class="input" name="social_media" placeholder="Satu URL https:// per baris"><?php echo e($settings['social_media'] ?? ''); ?></textarea><small>Masukkan satu URL media sosial per baris.</small></label>
<label>Deskripsi Footer<textarea class="input" name="footer_description"><?php echo e($settings['footer_description'] ?? ''); ?></textarea></label>
<label>Teks Copyright<input class="input" name="copyright_text" value="<?php echo e($settings['copyright_text'] ?? ''); ?>"></label>
<label>Logo Situs<input class="input" type="file" name="site_logo" accept="image/png,image/jpeg,image/webp,image/svg+xml"></label>
</div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Pengaturan</button></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\operator\settings.blade.php ENDPATH**/ ?>