<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pratinjau laporan</title>
<style>.paper{max-width:794px;margin:16px auto;padding:36px;background:#fff;box-shadow:0 4px 24px #0c1c3826}body{background:#EEF1F8}.tools{text-align:center}.tools a{display:inline-block;padding:10px 18px;background:#27498B;color:#fff;border-radius:99px;text-decoration:none;font-family:sans-serif}@media print{.tools{display:none}.paper{box-shadow:none;margin:0;padding:0}}</style></head>
<body><p class="tools"><a href="{{ route('statistics.pdf', $query) }}">Unduh PDF</a></p><div class="paper">@include('pdf.report', ['logo' => asset('images/unud-logo.png')])</div></body></html>
