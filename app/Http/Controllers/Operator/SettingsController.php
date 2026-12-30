<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Support\ActivityLogger;
use App\Support\MediaStore;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /** tab => [judul, [kunci => [label, jenis, aturan]]] */
    public static function tabs(string $group): array
    {
        $text = fn (string $label, int $max = 255) => [$label, 'text', "nullable|string|max:$max"];
        $area = fn (string $label, int $max = 10000) => [$label, 'textarea', "nullable|string|max:$max"];
        $url = fn (string $label) => [$label, 'url', 'nullable|url:http,https|max:255'];

        $profile = [
            'profil' => ['Profil', ['profile_description' => $area('Deskripsi Ditmawa'), 'duties' => $area('Tugas dan fungsi (satu per baris)'), 'motto' => $text('Motto', 500)]],
            'visi' => ['Visi dan misi', ['vision' => $area('Visi', 5000), 'mission' => $area('Misi (satu per baris)')]],
        ];
        $site = [
            'identitas' => ['Identitas', ['site_name' => $text('Nama situs', 150), 'site_description' => $area('Deskripsi singkat', 500), 'footer_description' => $area('Teks footer', 1000), 'copyright_text' => $text('Teks hak cipta'), 'site_logo' => ['Logo', 'image', 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048']]],
            'kontak' => ['Kontak', ['address' => $area('Alamat', 1000), 'contact_email' => ['Email', 'email', 'nullable|email|max:255'], 'contact_phone' => $text('Telepon', 50), 'open_time' => ['Jam buka (WITA)', 'time', 'nullable|date_format:H:i'], 'close_time' => ['Jam tutup (WITA)', 'time', 'nullable|date_format:H:i'], 'service_hours' => $text('Keterangan jam layanan'), 'map_url' => $url('Tautan peta')]],
            'sosial' => ['Media sosial', ['social_media' => $area('Tautan media sosial (satu per baris)', 1000)]],
            'konseling' => ['Konseling dan darurat', ['counseling_name' => $text('Nama kanal konseling'), 'counseling_contact' => $text('Kontak konseling'), 'counseling_hours' => $text('Jam layanan konseling'), 'counseling_url' => $url('Tautan konseling'), 'emergency_contact' => $area('Kontak darurat (satu per baris)', 1000), 'taskforce_contact' => $text('Kontak Satgas penanganan kekerasan')]],
            'asisten' => ['Asisten AI', ['ai_knowledge' => $area('Pengetahuan tambahan untuk asisten chat (pisahkan tiap topik dengan baris kosong; baris pertama jadi judul)', 20000)]],
            'privasi' => ['Privasi', ['privacy_policy' => $area('Kebijakan privasi')]],
        ];

        return $group === 'profile' ? $profile : $site;
    }

    public function edit(Request $request)
    {
        $group = $request->route()->defaults['group'];

        return view('operator.settings', ['group' => $group, 'tabs' => self::tabs($group), 'values' => WebsiteSetting::pluck('value', 'key')->all()]);
    }

    public function update(Request $request)
    {
        $group = $request->input('group') === 'profile' ? 'profile' : 'site';
        $fields = collect(self::tabs($group))->flatMap(fn ($tab) => $tab[1]);
        $data = $request->validate($fields->map(fn ($f) => $f[2])->all());
        foreach ($data as $key => $value) {
            if ($key === 'site_logo') {
                $value = MediaStore::put($request->file($key), 'branding');
            }
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        ActivityLogger::log('settings.updated', $group === 'profile' ? 'Memperbarui profil direktorat' : 'Memperbarui pengaturan website');

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
