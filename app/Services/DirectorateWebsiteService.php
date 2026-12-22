<?php

namespace App\Services;

use App\Models\WebsiteSetting;

class DirectorateWebsiteService
{
    /** @return array<string,string> */
    public function settings(): array
    {
        $defaults = [
            'site_name' => 'Direktorat Kemahasiswaan',
            'site_description' => 'Pusat layanan, informasi, dan pengembangan mahasiswa Universitas Udayana.',
            'profile_description' => '',
            'vision' => '',
            'mission' => '',
            'motto' => '',
            'address' => '',
            'contact_email' => '',
            'contact_phone' => '',
            'social_media' => '',
            'footer_description' => '',
            'copyright_text' => '',
            'site_logo' => '',
        ];

        $stored = WebsiteSetting::query()->pluck('value', 'key')->map(fn ($value) => (string) $value)->all();

        return array_merge($defaults, $stored);
    }

    public function get(string $key, ?string $default = null): ?string
    {
        return $this->settings()[$key] ?? $default;
    }
}
