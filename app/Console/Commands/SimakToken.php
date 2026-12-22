<?php

namespace App\Console\Commands;

use App\Support\Simak\SimakTokenVerifier;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SimakToken extends Command
{
    protected $signature = 'simak:token {id : NIM/NIP pengguna (klaim sub)} {--role=mahasiswa} {--name=} {--email=} {--nim=} {--nidn=} {--prodi=} {--fakultas=} {--to=}';

    protected $description = 'Membuat URL SSO uji (meniru token yang dikirim SIMAK-NG) untuk pengembangan.';

    public function handle(): int
    {
        if (! config('simak.sso.secret')) {
            $this->error('Isi SIMAK_SSO_SECRET di .env terlebih dahulu (php artisan simak:secret).');

            return self::FAILURE;
        }

        $claims = array_filter([
            'iss' => config('simak.sso.issuer'), 'aud' => config('simak.sso.audience'),
            'iat' => time(), 'exp' => time() + 120, 'jti' => (string) Str::uuid(),
            'sub' => $this->argument('id'), 'role' => $this->option('role'),
            'name' => $this->option('name') ?: 'Pengguna '.$this->argument('id'),
            'email' => $this->option('email'), 'nim' => $this->option('nim'), 'nidn' => $this->option('nidn'),
            'study_program' => $this->option('prodi'), 'faculty' => $this->option('fakultas'),
        ]);
        $query = ['token' => SimakTokenVerifier::issue($claims)] + ($this->option('to') ? ['to' => $this->option('to')] : []);

        $this->line(rtrim(config('app.url'), '/').'/sso?'.http_build_query($query));
        $this->comment('Berlaku 2 menit dan hanya bisa dipakai sekali.');

        return self::SUCCESS;
    }
}
