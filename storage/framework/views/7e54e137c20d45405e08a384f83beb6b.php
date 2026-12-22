<?php $__env->startSection('title',$title); ?>
<?php $__env->startSection('breadcrumb'); ?>
<?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => [['label'=>'CMS Direktorat'],['label'=>$title]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label'=>'CMS Direktorat'],['label'=>$title]])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $title,'description' => 'Kelola '.$title.' yang ditampilkan pada website publik.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Kelola '.$title.' yang ditampilkan pada website publik.')]); ?>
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
<div class="cms-section-grid">
<form class="surface-card cms-form" method="post" action="<?php echo e($edit ? route('operator.cms.update',[$section,$edit->id]) : route('operator.cms.store',$section)); ?>" enctype="multipart/form-data">
<?php echo csrf_field(); ?> <?php if($edit): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
<h2><?php echo e($edit ? 'Ubah Data' : 'Tambah Data'); ?></h2>
<div class="field-grid">
<?php switch($section):
case ('agenda'): ?>
<label>Judul*<input class="input" name="title" value="<?php echo e($edit->title ?? ''); ?>" required></label>
<label>Lokasi<input class="input" name="location" value="<?php echo e($edit->location ?? ''); ?>"></label>
<label>Mulai*<input class="input" type="datetime-local" name="start_at" value="<?php echo e(optional($edit->start_at ?? null)->format('Y-m-d\TH:i')); ?>" required></label>
<label>Selesai<input class="input" type="datetime-local" name="end_at" value="<?php echo e(optional($edit->end_at ?? null)->format('Y-m-d\TH:i')); ?>"></label>
<label>URL Pendaftaran<input class="input" type="url" name="registration_url" value="<?php echo e($edit->registration_url ?? ''); ?>"></label>
<label>Penyelenggara<input class="input" name="organizer" value="<?php echo e($edit->organizer ?? ''); ?>"></label>
<label>Status<select class="input" name="status"><option value="published" <?php if(($edit->status ?? 'published')==='published'): echo 'selected'; endif; ?>>Publikasi</option><option value="draft" <?php if(($edit->status ?? '')==='draft'): echo 'selected'; endif; ?>>Draft</option><option value="archived" <?php if(($edit->status ?? '')==='archived'): echo 'selected'; endif; ?>>Arsip</option></select></label>
<label class="full">Poster<input class="input" type="file" name="poster" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="5"><?php echo e($edit->description ?? ''); ?></textarea></label>
<?php break; ?>
<?php case ('layanan'): ?>
<label>Nama*<input class="input" name="name" value="<?php echo e($edit->name ?? ''); ?>" required></label>
<label>Ikon<input class="input" name="icon" value="<?php echo e($edit->icon ?? ''); ?>" placeholder="trophy"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="<?php echo e($edit->sort_order ?? 0); ?>"></label>
<label>URL Eksternal<input class="input" type="url" name="external_url" value="<?php echo e($edit->external_url ?? ''); ?>"></label>
<label class="full">Ringkasan<textarea class="input" name="short_description" rows="3"><?php echo e($edit->short_description ?? ''); ?></textarea></label>
<label class="full">Deskripsi<textarea class="input" name="content" rows="5"><?php echo e($edit->content ?? ''); ?></textarea></label>
<label>Persyaratan<textarea class="input" name="requirements" rows="4"><?php echo e($edit->requirements ?? ''); ?></textarea></label>
<label>Prosedur<textarea class="input" name="procedure" rows="4"><?php echo e($edit->procedure ?? ''); ?></textarea></label>
<label class="full">Gambar<input class="input" type="file" name="image" accept="image/png,image/jpeg,image/webp"></label>
<label><input type="checkbox" name="is_active" value="1" <?php if($edit?->is_active ?? true): echo 'checked'; endif; ?>> Aktif</label>
<?php break; ?>
<?php case ('tautan'): ?>
<label>Nama*<input class="input" name="name" value="<?php echo e($edit->name ?? ''); ?>" required></label>
<label>Kategori<input class="input" name="category" value="<?php echo e($edit->category ?? 'portal'); ?>"></label>
<label>URL*<input class="input" type="url" name="url" value="<?php echo e($edit->url ?? ''); ?>" required></label>
<label>Target<select class="input" name="target"><option value="_blank" <?php if(($edit->target ?? '_blank')==='_blank'): echo 'selected'; endif; ?>>Tab baru</option><option value="_self" <?php if(($edit->target ?? '')==='_self'): echo 'selected'; endif; ?>>Tab sama</option></select></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="<?php echo e($edit->sort_order ?? 0); ?>"></label>
<label>Logo<input class="input" type="file" name="logo" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="3"><?php echo e($edit->description ?? ''); ?></textarea></label>
<label><input type="checkbox" name="is_active" value="1" <?php if($edit?->is_active ?? true): echo 'checked'; endif; ?>> Aktif</label>
<?php break; ?>
<?php case ('organisasi'): ?>
<label>Nama*<input class="input" name="name" value="<?php echo e($edit->name ?? ''); ?>" required></label>
<label>Jabatan*<input class="input" name="title" value="<?php echo e($edit->title ?? ''); ?>" required></label>
<label>Unit<input class="input" name="unit_name" value="<?php echo e($edit->unit_name ?? ''); ?>"></label>
<label>Atasan<select class="input" name="parent_id"><option value="">Tidak ada</option><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($item->id); ?>" <?php if(($edit->parent_id ?? null)===$item->id): echo 'selected'; endif; ?>><?php echo e($item->title); ?> - <?php echo e($item->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
<label>Email<input class="input" type="email" name="email" value="<?php echo e($edit->email ?? ''); ?>"></label>
<label>Telepon<input class="input" name="phone" value="<?php echo e($edit->phone ?? ''); ?>"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="<?php echo e($edit->sort_order ?? 0); ?>"></label>
<label>Foto<input class="input" type="file" name="photo" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="4"><?php echo e($edit->description ?? ''); ?></textarea></label>
<label><input type="checkbox" name="is_active" value="1" <?php if($edit?->is_active ?? true): echo 'checked'; endif; ?>> Aktif</label>
<?php break; ?>
<?php case ('galeri'): ?>
<label>Judul Album*<input class="input" name="title" value="<?php echo e($edit->title ?? ''); ?>" required></label>
<label>Tanggal Kegiatan<input class="input" type="date" name="event_date" value="<?php echo e(optional($edit->event_date ?? null)->format('Y-m-d')); ?>"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="4"><?php echo e($edit->description ?? ''); ?></textarea></label>
<label class="full">Cover<input class="input" type="file" name="cover_image" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Foto Album (maks. 20)<input class="input" type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple></label>
<label><input type="checkbox" name="is_published" value="1" <?php if($edit?->is_published ?? true): echo 'checked'; endif; ?>> Publikasi</label>
<?php break; ?>
<?php case ('dokumen'): ?>
<label>Judul*<input class="input" name="title" value="<?php echo e($edit->title ?? ''); ?>" required></label>
<label>Kategori<input class="input" name="category" value="<?php echo e($edit->category ?? 'umum'); ?>"></label>
<label class="full">File <?php if(!$edit): ?>* wajib saat membuat@else boleh kosong saat mengubah@endif<input class="input" type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" <?php if(!$edit): ?> required <?php endif; ?>></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="4"><?php echo e($edit->description ?? ''); ?></textarea></label>
<label><input type="checkbox" name="is_public" value="1" <?php if($edit?->is_public ?? true): echo 'checked'; endif; ?>> Dokumen publik</label>
<?php break; ?>
<?php case ('faq'): ?>
<label>Pertanyaan*<input class="input" name="question" value="<?php echo e($edit->question ?? ''); ?>" required></label>
<label>Kategori<input class="input" name="category" value="<?php echo e($edit->category ?? 'umum'); ?>"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="<?php echo e($edit->sort_order ?? 0); ?>"></label>
<label class="full">Jawaban*<textarea class="input" name="answer" rows="5" required><?php echo e($edit->answer ?? ''); ?></textarea></label>
<label><input type="checkbox" name="is_active" value="1" <?php if($edit?->is_active ?? true): echo 'checked'; endif; ?>> Aktif</label>
<?php break; ?>
<?php case ('banner'): ?>
<label>Judul*<input class="input" name="title" value="<?php echo e($edit->title ?? ''); ?>" required></label>
<label>Subtitle<textarea class="input" name="subtitle" rows="3"><?php echo e($edit->subtitle ?? ''); ?></textarea></label>
<label>Teks Tombol<input class="input" name="button_text" value="<?php echo e($edit->button_text ?? ''); ?>"></label>
<label>URL Tombol<input class="input" type="url" name="button_url" value="<?php echo e($edit->button_url ?? ''); ?>"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="<?php echo e($edit->sort_order ?? 0); ?>"></label>
<label>Mulai<input class="input" type="datetime-local" name="starts_at" value="<?php echo e(optional($edit->starts_at ?? null)->format('Y-m-d\TH:i')); ?>"></label>
<label>Selesai<input class="input" type="datetime-local" name="ends_at" value="<?php echo e(optional($edit->ends_at ?? null)->format('Y-m-d\TH:i')); ?>"></label>
<label>Gambar<input class="input" type="file" name="image" accept="image/png,image/jpeg,image/webp"></label>
<label><input type="checkbox" name="is_active" value="1" <?php if($edit?->is_active ?? true): echo 'checked'; endif; ?>> Aktif</label>
<?php break; ?>
<?php case ('menu'): ?>
<label>Label*<input class="input" name="label" value="<?php echo e($edit->label ?? ''); ?>" required></label>
<label>URL<input class="input" name="url" value="<?php echo e($edit->url ?? ''); ?>" placeholder="/berita atau https://..."></label>
<label>Nama Route<input class="input" name="route_name" value="<?php echo e($edit->route_name ?? ''); ?>" placeholder="public.news.index"></label>
<label>Parent<select class="input" name="parent_id"><option value="">Menu utama</option><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($item->id); ?>" <?php if(($edit->parent_id ?? null)===$item->id): echo 'selected'; endif; ?>><?php echo e($item->label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="<?php echo e($edit->sort_order ?? 0); ?>"></label>
<label><input type="checkbox" name="is_dropdown" value="1" <?php if($edit?->is_dropdown ?? false): echo 'checked'; endif; ?>> Dropdown</label>
<label><input type="checkbox" name="is_active" value="1" <?php if($edit?->is_active ?? true): echo 'checked'; endif; ?>> Aktif</label>
<?php break; ?>
<?php endswitch; ?>
</div>
<div class="form-actions"><?php if($edit): ?><a class="btn btn-secondary" href="<?php echo e(route('operator.cms.section',$section)); ?>">Batal</a><?php endif; ?><button class="btn btn-primary" type="submit"><?php echo e($edit?'Simpan Perubahan':'Tambah'); ?></button></div>
</form>
<div class="surface-card"><h2>Daftar <?php echo e($title); ?></h2><div class="cms-list"><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><div><strong><?php echo e($item->title ?? $item->name ?? $item->question ?? $item->label ?? '-'); ?></strong><span><?php echo e($item->status ?? ($item->is_active ? 'Aktif' : '')); ?></span></div><div><a class="btn btn-secondary btn-sm" href="<?php echo e(route('operator.cms.section',[$section,'edit'=>$item->id])); ?>">Edit</a><form method="post" action="<?php echo e(route('operator.cms.destroy',[$section,$item->id])); ?>" data-confirm="Hapus data ini?"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger btn-sm">Hapus</button></form></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada data.</p><?php endif; ?></div><div class="pagination"><?php echo e($items->links()); ?></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\operator\cms\section.blade.php ENDPATH**/ ?>