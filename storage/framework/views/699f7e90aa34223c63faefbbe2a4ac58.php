<?php $__env->startSection('title', $news->exists ? 'Ubah Berita' : 'Tambah Berita'); ?>
<?php $__env->startSection('breadcrumb'); ?>
<?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => [['label'=>'CMS Direktorat'],['label'=>'Berita','route'=>route('operator.news.index')],['label'=>$news->exists?'Ubah Berita':'Tambah Berita']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label'=>'CMS Direktorat'],['label'=>'Berita','route'=>route('operator.news.index')],['label'=>$news->exists?'Ubah Berita':'Tambah Berita']])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $news->exists?'Ubah Berita':'Tambah Berita','description' => 'Publikasikan informasi untuk website Direktorat.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($news->exists?'Ubah Berita':'Tambah Berita'),'description' => 'Publikasikan informasi untuk website Direktorat.']); ?>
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
<form class="surface-card cms-form" method="post" action="<?php echo e($news->exists ? route('operator.news.update',$news) : route('operator.news.store')); ?>" enctype="multipart/form-data">
<?php echo csrf_field(); ?> <?php if($news->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
<div class="field-grid">
<label>Judul Berita*<input class="input" name="title" value="<?php echo e(old('title',$news->title)); ?>" required maxlength="200"></label>
<label>Slug<input class="input" name="slug" value="<?php echo e(old('slug',$news->slug)); ?>" maxlength="220"></label>
<label>Kategori<select class="input" name="category_id"><option value="">Tanpa kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->id); ?>" <?php if(old('category_id',$news->category_id)==$category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
<label>Status<select class="input" name="status"><option value="draft" <?php if(old('status',$news->status)==='draft'): echo 'selected'; endif; ?>>Draft</option><option value="published" <?php if(old('status',$news->status)==='published'): echo 'selected'; endif; ?>>Publikasi</option><option value="archived" <?php if(old('status',$news->status)==='archived'): echo 'selected'; endif; ?>>Arsip</option></select></label>
<label>Ringkasan<textarea class="input" name="excerpt" rows="3"><?php echo e(old('excerpt',$news->excerpt)); ?></textarea></label>
<label>Tanggal Publikasi<input class="input" type="datetime-local" name="published_at" value="<?php echo e(old('published_at', optional($news->published_at)->format('Y-m-d\TH:i'))); ?>"></label>
<label class="full">Isi Berita*
    <div class="rich-editor" data-rich-editor>
        <div class="rich-editor-toolbar" aria-label="Toolbar editor">
            <button type="button" data-command="bold"><b>B</b></button>
            <button type="button" data-command="italic"><i>I</i></button>
            <button type="button" data-command="insertUnorderedList">Daftar</button>
            <button type="button" data-command="formatBlock" data-value="h2">Judul</button>
            <button type="button" data-command="formatBlock" data-value="p">Paragraf</button>
        </div>
        <div class="rich-editor-area" contenteditable="true" role="textbox" aria-multiline="true"><?php echo old('content',$news->content); ?></div>
        <textarea name="content" hidden required><?php echo e(old('content',$news->content)); ?></textarea>
    </div>
</label>
<label>Thumbnail<input class="input" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp"></label>
<label>Featured Image<input class="input" type="file" name="featured_image" accept="image/png,image/jpeg,image/webp"></label>
<label>URL Video (YouTube/Vimeo)<input class="input" type="url" name="video_url" value="<?php echo e(old('video_url',$news->video_url)); ?>" placeholder="https://youtu.be/..."></label>
<p class="full muted">Gambar maksimal 100 MB. Batas server saat ini: <?php echo e(ini_get('upload_max_filesize')); ?> per berkas, <?php echo e(ini_get('post_max_size')); ?> per kiriman.</p>
<label>Caption Gambar<input class="input" name="image_caption" value="<?php echo e(old('image_caption',$news->image_caption)); ?>"></label>
<label>SEO Title<input class="input" name="seo_title" value="<?php echo e(old('seo_title',$news->seo_title)); ?>"></label>
<label>Meta Description<textarea class="input" name="meta_description"><?php echo e(old('meta_description',$news->meta_description)); ?></textarea></label>
<label><input type="checkbox" name="is_featured" value="1" <?php if(old('is_featured',$news->is_featured)): echo 'checked'; endif; ?>> Jadikan featured</label>
</div>
<div class="form-actions"><a class="btn btn-secondary" href="<?php echo e(route('operator.news.index')); ?>">Batal</a><button class="btn btn-primary" type="submit">Simpan Berita</button></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\operator\news\form.blade.php ENDPATH**/ ?>