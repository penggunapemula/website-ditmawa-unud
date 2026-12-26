<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    public const STATUS = ['Baru', 'Diproses', 'Selesai'];

    public const CATEGORIES = ['Layanan kemahasiswaan', 'Beasiswa', 'Ormawa dan UKM', 'Fasilitas', 'Pertanyaan umum', 'Lainnya'];

    protected $guarded = ['id'];

    protected $hidden = ['secret_hash'];

    protected $casts = ['replied_at' => 'datetime'];
}
