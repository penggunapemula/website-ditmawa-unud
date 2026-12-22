# Diagram Alur (ringkasan dari 6 diagram sumber)

## Status Prestasi
```mermaid
stateDiagram-v2
  [*] --> Draft
  Draft --> MenungguDosen: kirim
  MenungguDosen --> PerluRevisiDosen
  MenungguDosen --> DitolakDosen
  MenungguDosen --> MenungguAdmin: disetujui dosen
  PerluRevisiDosen --> MenungguDosen: kirim ulang
  MenungguAdmin --> PerluRevisiAdmin
  MenungguAdmin --> DitolakAdmin
  MenungguAdmin --> Disetujui: dipublikasikan ke arsip
  PerluRevisiAdmin --> MenungguAdmin: kirim ulang
```

## Status PKM
```mermaid
stateDiagram-v2
  [*] --> Draft
  Draft --> MenungguDosen: kirim (validasi data & dokumen)
  MenungguDosen --> PerluRevisiDosen
  MenungguDosen --> DitolakDosen
  MenungguDosen --> MenungguAdmin
  PerluRevisiDosen --> MenungguDosen
  MenungguAdmin --> PerluRevisiAdmin
  MenungguAdmin --> DitolakAdmin
  MenungguAdmin --> SeleksiInternal
  PerluRevisiAdmin --> MenungguAdmin
  SeleksiInternal --> TidakLolosInternal
  SeleksiInternal --> MenungguHasilEksternal: dicatat ke SIMBELMAWA
  MenungguHasilEksternal --> Didanai
  MenungguHasilEksternal --> TidakDidanai
```

## Percakapan
```mermaid
flowchart TD
  A[Pengguna buka Chat] --> B{Hak akses & hubungan?}
  B -- tidak --> X[Akses ditolak]
  B -- ya --> C{Percakapan aktif sudah ada?}
  C -- ya --> D[Buka riwayat]
  C -- tidak --> E[Buat percakapan baru]
  D --> F[Tulis pesan + lampiran]
  E --> F
  F --> G{Valid?}
  G -- ya --> H[Simpan pesan] --> I[Notifikasi + broadcast] --> J[Penerima membaca / membalas]
  J --> K{Lanjut?}
  K -- ya --> F
  K -- tidak --> L[Tandai Selesai] --> M[Riwayat tersimpan]
```

## DFD Level 0
Entitas **Mahasiswa**, **Dosen**, **Admin** berinteraksi dengan satu proses utama per modul:
- *Sistem Informasi Prestasi*: mahasiswa → data prestasi, anggota, dokumen, revisi, chat; dosen → keputusan verifikasi; admin → data master, keputusan akhir, publikasi. Keluaran: status, catatan revisi, daftar tugas, laporan, notifikasi.
- *Sistem Informasi PKM*: mahasiswa → tim, skema, proposal, dokumen, revisi, bimbingan; dosen → hasil bimbingan, persetujuan/penolakan, penilaian; admin → skema, periode, persyaratan, hasil seleksi. Keluaran: info skema/jadwal, status proposal, catatan, notifikasi, laporan.
