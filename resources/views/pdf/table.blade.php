<style>body{font:11px DejaVu Sans;color:#17263D}h1{color:#132A4F;font-size:18px;border-bottom:3px solid #F2C200;padding-bottom:6px}table{width:100%;border-collapse:collapse}th{background:#132A4F;color:#fff;text-align:left}td,th{border:1px solid #E5EAF0;padding:5px}</style>
<h1>Direktorat Kemahasiswaan Universitas Udayana<br>{{ $title }}</h1>
<table><tr><th>Kategori</th><th>Kode</th><th>Nama</th><th>Deskripsi</th><th>Peserta</th></tr>@foreach($rows as $r)<tr>@foreach($r as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</table>
<p>Dicetak {{ now()->translatedFormat('d F Y H.i') }} WITA</p>
