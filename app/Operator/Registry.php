<?php

namespace App\Operator;

use App\Operator\Resources as R;

class Registry
{
    public const MAP = [
        'berita' => R\BeritaResource::class, 'pengumuman' => R\PengumumanResource::class, 'agenda' => R\AgendaResource::class,
        'galeri' => R\GaleriResource::class, 'dokumen' => R\DokumenResource::class, 'faq' => R\FaqResource::class,
        'banner' => R\BannerResource::class, 'cerita' => R\CeritaResource::class, 'panduan' => R\PanduanResource::class,
        'layanan' => R\LayananResource::class, 'beasiswa' => R\BeasiswaResource::class, 'ormawa' => R\OrmawaResource::class,
        'alur' => R\AlurResource::class, 'tautan' => R\SistemResource::class, 'jadwal' => R\JadwalResource::class,
        'organisasi' => R\OrganisasiResource::class, 'menu' => R\MenuResource::class, 'prestasi' => R\PrestasiResource::class,
        'pkm-skema' => R\SkemaResource::class, 'pkm-periode' => R\PeriodeResource::class,
    ];

    public static function get(string $key): Resource
    {
        abort_unless(isset(self::MAP[$key]), 404);

        return app(self::MAP[$key]);
    }
}
