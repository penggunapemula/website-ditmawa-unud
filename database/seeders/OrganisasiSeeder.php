<?php
namespace Database\Seeders;
use App\Models\OrganizationalPosition as Pos;
use Illuminate\Database\Seeder;

/** Susunan CONTOH; nama diisi admin lewat CMS > Struktur Organisasi. */
class OrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $add = function (string $title, ?Pos $parent = null, ?string $unit = null) {
            $p = Pos::firstOrNew(['title' => $title]);
            $p->fill(['name' => $p->name ?: '[Nama]', 'parent_id' => $parent?->id, 'unit_name' => $unit, 'is_active' => true, 'sort_order' => $p->sort_order ?? 0])->save();

            return $p;
        };
        $top = $add('Direktur Kemahasiswaan');
        $admin = $add('Staf Administrasi dan Persuratan', $top, 'Staf');
        $data = $add('Staf Olah Data', $top, 'Staf');
        $add('Anggota Administrasi', $admin);
        $add('Anggota Data', $data);
        $sub = $add('Kasubdit Prestasi dan Ormawa', $top);
        $add('Kasi Prestasi', $sub);
        foreach (['Koordinator PKM', 'Koordinator P2MW dan PPK Ormawa', 'Koordinator Pilmapres', 'Koordinator Media'] as $title) {
            $add('Anggota '.str_replace('Koordinator ', '', $title), $add($title, $top));
        }
        foreach (['Penasihat Akademik', 'Penasihat Kewirausahaan', 'Penasihat Riset'] as $title) {
            $add($title, null, 'Penasihat');
        }
    }
}
