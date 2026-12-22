# Integrasi dengan SIMAK-NG (tanpa login ulang)

Pengguna sudah masuk di SIMAK-NG, jadi aplikasi ini **tidak menampilkan form login**. SIMAK-NG hanya perlu
mengarahkan pengguna ke satu alamat berisi token bertanda tangan berumur pendek. Aplikasi memverifikasinya,
membuat/memperbarui akun lokal, lalu langsung membuka dashboard sesuai role.

```
Pengguna (sudah login di SIMAK) ──klik menu "Kemahasiswaan"──▶ SIMAK membuat JWT (2 menit)
        ▶ redirect  https://<aplikasi>/sso?token=<JWT>[&to=/pkm/mahasiswa]
        ▶ aplikasi verifikasi → buat/ubah akun → sesi lokal → dashboard
```

> Catatan: mekanisme serah-terima ini (JWT HS256 bersama) adalah usulan yang paling sederhana dan aman. Bila tim
> SIMAK-NG sudah punya mekanisme lain (OAuth2/OIDC, sesi bersama, header dari gateway), cukup ganti isi
> `SsoController::consume()`; `SimakUserProvisioner` (pembuatan akun) dan seluruh aplikasi tetap sama.

## 1. Konfigurasi sisi aplikasi (`.env`)
```ini
SIMAK_AUTH_MODE=simak
SIMAK_PORTAL_URL=https://simak-ng.unud.ac.id
SIMAK_SSO_SECRET=<hasil: php artisan simak:secret>   # rahasia yang sama dipasang di SIMAK-NG
SIMAK_SSO_ISSUER=simak-ng
SIMAK_SSO_AUDIENCE=kemahasiswaan
```
Lalu `php artisan migrate` (menambah kolom `users.simak_id`) dan `php artisan config:clear`.

## 2. Token yang dibuat SIMAK-NG
JWT **HS256**, ditandatangani dengan `SIMAK_SSO_SECRET`.

| Klaim | Wajib | Keterangan |
|---|---|---|
| `iss` | ya | harus sama dengan `SIMAK_SSO_ISSUER` (default `simak-ng`) |
| `aud` | ya | harus memuat `SIMAK_SSO_AUDIENCE` (default `kemahasiswaan`) |
| `exp` | ya | kedaluwarsa; maksimal 5 menit dari sekarang (disarankan 60–120 detik) |
| `jti` | ya | ID unik; token hanya bisa dipakai **sekali** (cegah replay) |
| `sub` | ya | NIM (mahasiswa) / NIP-NIDN (dosen) / ID admin — kunci akun |
| `name` | ya | nama lengkap |
| `role` | ya | `mahasiswa`, `dosen`, atau `admin` (padanan lain di `config/simak.php` → `role_map`) |
| `email` | tidak | bila kosong dibuat `<sub>@simak.unud.ac.id` |
| `nim`, `entry_year`, `study_program` (kode prodi) | tidak | profil mahasiswa |
| `nidn`, `faculty` (kode fakultas), `phone` | tidak | profil dosen |

Contoh sisi SIMAK-NG (PHP, tanpa pustaka):
```php
$b64 = fn ($v) => rtrim(strtr(base64_encode($v), '+/', '-_'), '=');
$head = $b64(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
$body = $b64(json_encode([
    'iss' => 'simak-ng', 'aud' => 'kemahasiswaan', 'iat' => time(), 'exp' => time() + 120,
    'jti' => bin2hex(random_bytes(16)),
    'sub' => $mahasiswa->nim, 'name' => $mahasiswa->nama, 'email' => $mahasiswa->email, 'role' => 'mahasiswa',
    'nim' => $mahasiswa->nim, 'entry_year' => $mahasiswa->angkatan, 'study_program' => $mahasiswa->kode_prodi,
]));
$sig = $b64(hash_hmac('sha256', "$head.$body", env('KEMAHASISWAAN_SSO_SECRET'), true));
return redirect("https://kemahasiswaan.unud.ac.id/sso?token=$head.$body.$sig");
```
Parameter opsional `&to=/jalur/internal` membuka halaman tertentu setelah masuk (hanya jalur internal; alamat luar diabaikan).

## 3. Uji tanpa SIMAK
```bash
php artisan simak:token 2508561001 --role=mahasiswa --name="Ni Made Contoh" --nim=2508561001 --prodi=TI
php artisan simak:token 198001 --role=dosen --nidn=0011223344 --fakultas=FT
php artisan simak:token adm1 --role=admin --to=/laporan
```
Perintah mencetak URL `/sso?token=…` (berlaku 2 menit, sekali pakai). Buka di browser untuk mencoba alur sebenarnya.

## 4. Perilaku di mode `simak`
- `/login` hanya menampilkan petunjuk "Buka dari SIMAK-NG"; login email/kata sandi dinonaktifkan (404).
- Akun dibuat otomatis saat pertama masuk, dan nama/role/profil disegarkan di setiap masuk (matikan sinkron role dengan `SIMAK_SSO_SYNC_ROLE=false`).
- Akun yang dinonaktifkan admin (`is_active=false`) ditolak.
- Menu profil menampilkan **Kembali ke SIMAK-NG**; "Keluar" mengembalikan ke portal. Ganti kata sandi disembunyikan.
- Keamanan: tanda tangan HMAC dibandingkan *constant-time*, `alg` selain HS256 ditolak (termasuk `none`), `exp`/`nbf`/`iss`/`aud` diperiksa, umur token dibatasi, `jti` sekali pakai, pengalihan `to` hanya ke jalur internal, sesi diregenerasi saat masuk, endpoint dibatasi 30 permintaan/menit.

## 5. Ditampilkan di dalam SIMAK-NG (iframe)
```ini
SIMAK_EMBEDDED=true
SIMAK_FRAME_ANCESTORS=https://simak-ng.unud.ac.id
```
- Hanya origin tersebut yang boleh membingkai aplikasi (`Content-Security-Policy: frame-ancestors`). Bila tidak tertanam, hanya `'self'`.
- Tampilan menyembunyikan merek & footer karena SIMAK sudah menyediakannya; sidebar dipertahankan sebagai navigasi modul.
- **Cookie sesi:** idealnya aplikasi berada di *subdomain yang sama* (mis. `kemahasiswaan.unud.ac.id`) sehingga cookie tetap *same-site*. Bila domain berbeda, set `SESSION_SAME_SITE=none` dan `SESSION_SECURE_COOKIE=true` (wajib HTTPS); sebagian browser memblokir cookie pihak ketiga sehingga cara tautan/redirect (bukan iframe) lebih andal.

## 6. Kembali ke mode mandiri
`SIMAK_AUTH_MODE=local` mengaktifkan lagi login email + kata sandi (akun demo dari `UserSeeder`).
