<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPrediksi extends Model
{
    protected $table = 'riwayat_prediksi'; // Pastikan nama tabel benar
    protected $primaryKey = 'id'; // Sesuaikan jika bukan id
    public $timestamps = true; // karena tidak ada `created_at` dan `updated_at`

    protected $fillable = [
        'id_petani',
        'nama_petani',
        'lokasi_lahan',
        'hasil_kode',
        'hasil_nama',
        'tanggal_prediksi',
    ];

    public function petani()
    {
        return $this->belongsTo(Petani::class, 'id_petani');
    }

    public function klasifikasi()
    {
        return $this->belongsTo(Klasifikasi::class, 'hasil', 'kode_klasifikasi');
    }
}
