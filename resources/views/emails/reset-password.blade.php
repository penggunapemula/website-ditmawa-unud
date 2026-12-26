<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Atur ulang kata sandi</title></head>
<body style="margin:0;background:#F6F7F9;font-family:Arial,sans-serif;color:#17263D">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px 12px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#fff;border:1px solid #E5EAF0">
<tr><td style="background:#0C1C38;color:#fff;padding:18px 24px;border-bottom:4px solid #F2C200">
<img src="{{ $message->embed(public_path('images/unud-logo.png')) }}" alt="Logo Universitas Udayana" width="44" style="vertical-align:middle;margin-right:12px">
<strong style="vertical-align:middle">Direktorat Kemahasiswaan, Universitas Udayana</strong></td></tr>
<tr><td style="padding:24px;font-size:16px;line-height:1.6">
<p>Halo {{ $name }},</p>
<p>Kami menerima permintaan untuk mengatur ulang kata sandi akun operator Anda.</p>
<p><a href="{{ $url }}" style="display:inline-block;background:#27498B;color:#fff;padding:12px 22px;text-decoration:none;border-radius:99px">Atur ulang kata sandi</a></p>
<p>Tautan ini berlaku {{ $minutes }} menit. Abaikan email ini bila Anda tidak memintanya.</p>
<p style="font-size:13px;color:#40516B;word-break:break-all">Bila tombol tidak berfungsi, salin alamat ini ke peramban: {{ $url }}</p>
</td></tr></table></td></tr></table></body></html>
