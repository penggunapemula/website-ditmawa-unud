@extends('layouts.app')
@section('title','Pengaturan Website')
@section('breadcrumb')
<x-breadcrumb :items="[['label'=>'CMS Direktorat'],['label'=>'Pengaturan Website']]" />
@endsection
@section('content')
<x-page-header title="Pengaturan Website" description="Kelola identitas, profil, visi, misi, kontak, dan logo situs." />
<form class="surface-card cms-form" method="post" action="{{ route('operator.settings.update') }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="field-grid">
<label>Nama Direktoral<input class="input" name="site_name" value="{{ $settings['site_name'] ?? '' }}"></label>
<label>Deskripsi Situs<textarea class="input" name="site_description">{{ $settings['site_description'] ?? '' }}</textarea></label>
<label>Deskripsi Profil<textarea class="input" name="profile_description" rows="5">{{ $settings['profile_description'] ?? '' }}</textarea></label>
<label>Visi<textarea class="input" name="vision" rows="4">{{ $settings['vision'] ?? '' }}</textarea></label>
<label>Misi<textarea class="input" name="mission" rows="7">{{ $settings['mission'] ?? '' }}</textarea></label>
<label>Motto<input class="input" name="motto" value="{{ $settings['motto'] ?? '' }}"></label>
<label>Alamat<textarea class="input" name="address" rows="3">{{ $settings['address'] ?? '' }}</textarea></label>
<label>Email<input class="input" type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}"></label>
<label>Telepon<input class="input" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}"></label>
<label>Media Sosial<textarea class="input" name="social_media" placeholder="Satu URL https:// per baris">{{ $settings['social_media'] ?? '' }}</textarea><small>Masukkan satu URL media sosial per baris.</small></label>
<label>Deskripsi Footer<textarea class="input" name="footer_description">{{ $settings['footer_description'] ?? '' }}</textarea></label>
<label>Teks Copyright<input class="input" name="copyright_text" value="{{ $settings['copyright_text'] ?? '' }}"></label>
<label>Logo Situs<input class="input" type="file" name="site_logo" accept="image/png,image/jpeg,image/webp,image/svg+xml"></label>
</div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Pengaturan</button></div>
</form>
@endsection
