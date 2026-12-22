# Modul Pengajuan Surat & Tanda Tangan Elektronik

## 1. Alur pengajuan surat
```
Mahasiswa mengajukan ─► [Tahap 1..n sesuai jenis surat] ─► Selesai (PDF final)
                              │
        Prodi: periksa ─► Kaprodi: setujui+tanda tangan ─► Dekanat: proses ─► Dekan: setujui+tanda tangan
```
Setiap **jenis surat** memiliki alur sendiri (tabel `letter_workflows`), misalnya:

| Jenis | Alur |
|---|---|
| Keterangan Aktif Kuliah, Keterangan Mahasiswa, Keterangan Prestasi | Periksa Prodi → TTD Kaprodi |
| Pengantar PKL, Pengantar Penelitian, Rekomendasi Beasiswa, Pengantar Kegiatan | Periksa Prodi → TTD Kaprodi → Proses Dekanat → TTD Dekan |
| Permohonan Izin Kegiatan | Periksa Prodi → Proses Dekanat → TTD Dekan |

Admin dapat mengubah alur (menu *Jenis & Alur Surat*); aturan: minimal satu tahap tanda tangan, tahap Prodi sebelum Dekanat, dan alur tidak dapat diubah selama masih ada pengajuan berjalan untuk jenis tersebut.

**Tindakan per tahap**
- *Petugas (periksa/proses)*: **Teruskan**, **Minta revisi** (catatan wajib), **Tolak** (alasan wajib).
- *Penandatangan*: **Setujui & tanda tangani** (centang pernyataan + kata sandi ulang), **Minta revisi**, **Tolak**.

**Revisi**: surat kembali ke mahasiswa (status *Perlu Revisi*). Saat dikirim ulang, `revision_no` naik, seluruh tanda tangan sebelumnya **dicabut** (`revoked_at`), dan alur dimulai dari tahap 1. Dokumen lama yang tidak diganti ikut dibawa.

**Penomoran**: nomor registrasi `SRT-2026-000001` saat diajukan; nomor surat resmi `001/UN14.FT/SKA/2026` diberikan sekali saat surat mencapai tahap tanda tangan pertama.

**Pemantauan**: halaman detail mahasiswa menampilkan progress bar dan timeline (tahap, waktu, petugas, catatan). Halaman memeriksa status tiap ±15 detik (`GET /surat/mahasiswa/{id}/status`) dan memperbarui panel bila berubah. Mahasiswa dan petugas menerima notifikasi di setiap perubahan penting.

**Riwayat**: setiap perubahan tercatat di `letter_status_histories` (status sebelum/sesudah, waktu, pelaku, catatan, dokumen terkait) dan `letter_approvals`.

## 2. Pembatasan akses
| Aktor | Cakupan |
|---|---|
| Mahasiswa | Hanya surat miliknya |
| Petugas Prodi | Hanya program studi pada `staff_profiles.study_program_id` |
| Petugas Dekanat | Hanya fakultas pada `staff_profiles.faculty_id` |
| Dosen | Hanya surat dalam cakupan **penugasan penandatangan aktif** miliknya (prodi/fakultas + jenis surat) |
| Admin | Melihat semua (hanya baca pada pengajuan); mengelola konfigurasi |

Dosen **tidak** otomatis boleh menandatangani. Kewenangan hanya berasal dari `signatory_assignments` (tingkat `prodi_sign` untuk satu program studi, `dekanat_sign` untuk satu fakultas, opsional dibatasi satu jenis surat dan masa berlaku). Pembatasan diterapkan di Policy, query (`LetterSubmission::accessibleTo`), dan ulang di `LetterWorkflowService`.

## 3. Alur Tanda Tangan Elektronik (TTE)
1. Pejabat membuka *Tanda Tangan Surat* → halaman tanda tangan menampilkan **pratinjau PDF** (berwatermark "PRATINJAU"), identitas & jabatan penandatangan, catatan petugas.
2. Pejabat mencentang pernyataan telah memeriksa, menekan **Setujui & tanda tangani**, lalu memasukkan **kata sandi akun** (autentikasi ulang) pada dialog konfirmasi. Percobaan salah dibatasi (5×/menit).
3. Dalam satu transaksi dengan penguncian baris: validasi tahap, penugasan, dan tidak ada persetujuan ganda (`unique(letter_submission_id, revision_no, step_order)`).
4. Sistem menghitung **hash SHA-256 isi dokumen** (data surat, isi surat yang dibekukan, hash lampiran, nomor, revisi), membuat **HMAC tanda tangan** (kunci `APP_KEY`) berisi hash dokumen + penandatangan + jabatan + tahap + waktu, menyimpan IP/user-agent, dan membuat **token verifikasi** acak.
5. Setelah tahap terakhir, **PDF final** dibuat (blok *Disetujui secara elektronik* dengan nama, jabatan, NIDN, waktu WITA, QR, kode tanda tangan), disimpan privat, dan hash SHA-256 berkas dicatat.
6. QR mengarah ke `/verifikasi/{token}` (publik, dibatasi laju). Halaman memeriksa: tanda tangan masih berlaku, HMAC asli, isi surat sama dengan saat ditandatangani, seluruh tahap selesai, dan **berkas PDF utuh** (hash dibandingkan ulang).
7. Setelah ditandatangani, isi tidak dapat diubah tanpa revisi resmi (revisi mencabut tanda tangan).

### Ini bukan TTE tersertifikasi
Yang diimplementasikan adalah **persetujuan elektronik internal**: identitas terautentikasi, audit log, integritas dokumen, dan verifikasi. Ia tidak memiliki sertifikat elektronik dari PSrE; PDF dan halaman verifikasi menyatakan hal ini secara eksplisit. Jangan menyebutnya "TTE tersertifikasi" dalam komunikasi resmi.

### Menyiapkan TTE tersertifikasi (PSrE)
Kontrak ada di `App\Modules\Surat\Services\Signing\SignatureProvider`. `PsreSignatureProvider` sengaja berupa *stub* yang menolak digunakan. Setelah institusi memiliki kerja sama, kredensial, dan dokumentasi API resmi PSrE:
1. Implementasikan `sign()` pada `PsreSignatureProvider` (kirim hash/PDF ke API PSrE, simpan sertifikat/ID transaksi, kembalikan `LetterSignature`).
2. Tambahkan kolom penampung sertifikat/ID transaksi lewat migration baru bila diperlukan.
3. Set `SURAT_SIGNATURE_PROVIDER=psre`.
Alur, policy, dan UI tidak perlu diubah; `isCertified()` otomatis menyembunyikan catatan "bukan TTE tersertifikasi" pada halaman tanda tangan.

## 4. Tabel database baru
`letter_types`, `letter_workflows`, `letter_templates`, `letter_submissions`, `letter_documents`, `letter_approvals`, `letter_signatures`, `letter_status_histories`, `signatory_assignments`, `document_verification_tokens`, `staff_profiles`, `announcements`, `activity_logs`. Tidak ada tabel lama yang diubah atau dihapus.

## 5. Template surat
Isi memakai placeholder: `{{nama}} {{nim}} {{prodi}} {{jenjang}} {{fakultas}} {{angkatan}} {{email}} {{telepon}} {{tahun_akademik}} {{tujuan}} {{keperluan}} {{ditujukan}} {{tanggal_pengajuan}} {{informasi_tambahan}} {{extra.<kunci>}}`. Baris berawalan `>` dirender dua kolom (`> Nama | {{nama}}`). Isi dibekukan saat pengajuan sehingga perubahan template tidak memengaruhi surat berjalan.
