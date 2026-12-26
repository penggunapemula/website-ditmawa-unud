<?php

namespace App\Support;

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Storage;

/** Pengaturan website; dibaca sekali per permintaan. Nilai kosong berarti disembunyikan. */
class Settings
{
    private ?array $values = null;

    private const DEFAULTS = [
        'site_name' => 'Direktorat Kemahasiswaan',
        'site_description' => 'Layanan dan informasi kemahasiswaan Universitas Udayana.',
    ];

    public function all(): array
    {
        return $this->values ??= array_merge(self::DEFAULTS, array_filter(WebsiteSetting::pluck('value', 'key')->all(), fn ($v) => (string) $v !== ''));
    }

    public function get(string $key, string $default = ''): string
    {
        return (string) ($this->all()[$key] ?? $default);
    }

    public function __get(string $key): string
    {
        return $this->get($key);
    }

    public function lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $this->get($key)))));
    }

    /** @return array<int,array{label:string,url:string}> */
    public function social(): array
    {
        $names = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'youtu.be' => 'YouTube', 'tiktok' => 'TikTok', 'x.com' => 'X', 'twitter' => 'X', 'linkedin' => 'LinkedIn'];

        return collect(preg_split('/[\s,]+/', $this->get('social_media')))
            ->filter(fn ($u) => str_starts_with($u, 'http') && filter_var($u, FILTER_VALIDATE_URL))
            ->map(function ($url) use ($names) {
                $host = preg_replace('/^www\./', '', (string) parse_url($url, PHP_URL_HOST));
                $label = collect($names)->first(fn ($n, $k) => $host === $k || str_starts_with($host, "$k.") || $host === "$k.com") ?? 'Situs web';

                return ['label' => $label, 'url' => $url];
            })->values()->all();
    }

    /** Status buka menurut jam layanan WITA; null bila jam belum diisi. */
    public function isOpenNow(): ?bool
    {
        $open = $this->get('open_time');
        $close = $this->get('close_time');
        if ($open === '' || $close === '') {
            return null;
        }
        $now = now('Asia/Makassar');

        return $now->isWeekday() && $now->format('H:i') >= $open && $now->format('H:i') < $close;
    }

    public function logo(): string
    {
        return $this->get('site_logo') ? Storage::url($this->get('site_logo')) : asset('images/unud-logo-112.png');
    }
}
