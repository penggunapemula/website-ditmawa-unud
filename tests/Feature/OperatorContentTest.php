<?php

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;

beforeEach(fn () => $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true])));

it('creates, edits, deletes and restores news', function () {
    $input = ['title' => 'Judul Sama', 'content' => '<p>Isi</p>', 'status' => 'published'];
    $this->post('/operator/berita', $input)->assertSessionHasNoErrors();
    $this->post('/operator/berita', $input)->assertSessionHasNoErrors();
    expect(News::pluck('slug')->all())->toBe(['judul-sama', 'judul-sama-2']);

    $news = News::first();
    $this->get(route('operator.news.edit', $news))->assertOk();
    $this->get('/operator/berita?status=published&q=Judul')->assertOk()->assertSee('Judul Sama');
    $this->delete(route('operator.news.destroy', $news))->assertRedirect();
    $this->get(route('operator.trash.index'))->assertOk()->assertSee('Judul Sama')->assertSee('Pulihkan');
    $this->post('/operator/konten/berita/massal', ['ids' => [$news->id], 'action' => 'restore'])->assertRedirect();
    expect(News::count())->toBe(2);
});

it('creates, unpublishes and deletes announcements', function () {
    $input = ['title' => 'Info', 'body' => 'Isi', 'category' => 'info', 'priority' => 'biasa', 'is_published' => 1];
    $this->post('/admin/pengumuman', $input)->assertSessionHasNoErrors();
    $a = Announcement::first();
    $this->get('/admin/pengumuman')->assertOk()->assertSee('Info');
    $this->get(route('admin.announcements.edit', $a))->assertOk();
    $this->post('/operator/konten/pengumuman/massal', ['ids' => [$a->id], 'action' => 'unpublish']);
    expect($a->fresh()->is_published)->toBeFalse();
    $this->post('/operator/konten/pengumuman/massal', ['ids' => [$a->id], 'action' => 'delete']);
    expect(Announcement::count())->toBe(0);
});
