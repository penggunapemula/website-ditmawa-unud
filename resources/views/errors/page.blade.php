<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Ditmawa Universitas Udayana</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:linear-gradient(135deg,#06143D,#27498B);color:#fff;font:16px/1.6 "Plus Jakarta Sans",system-ui,sans-serif;text-align:center}
        img{width:72px}h1{margin:12px 0 4px}a,button{display:inline-block;margin:6px;padding:12px 20px;border-radius:99px;border:1px solid #ffffff55;color:#fff;background:#ffffff1f;font:inherit;text-decoration:none;cursor:pointer}
        a.main{background:#F2C200;border-color:#F2C200;color:#0C1C38}input{padding:12px 16px;border-radius:99px;border:0;font:inherit;max-width:70vw}
    </style>
</head>
<body>
<main>
    <img src="/images/unud-logo.png" alt="Logo Universitas Udayana">
    <p>Direktorat Kemahasiswaan · Galat {{ $code }}</p>
    <h1>{{ $title }}</h1>
    <p>{{ $text }}</p>
    @if($code !== 500)<form action="/pencarian"><label for="q" hidden>Cari</label><input id="q" name="q" placeholder="Cari di website"><button>Cari</button></form>@endif
    <p><a class="main" href="/">Ke beranda</a>@if($code === 419)<a href="/operator/masuk">Masuk ulang</a>@endif<a href="javascript:history.back()">Kembali</a></p>
</main>
</body>
</html>
