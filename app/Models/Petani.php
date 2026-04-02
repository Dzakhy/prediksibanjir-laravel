<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    use HasFactory;

    protected $table = 'petani'; // Nama tabel di database
    protected $primaryKey = 'id_petani'; // Nama kolom primary key
    public $timestamps = true; // Nonaktifkan created_at & updated_at jika tidak digunakan

    protected $fillable = [
        'nama',
        'nik',
        'no_wa',
        'lokasi_lahan',
        // 'is_deleted',
    ];
}
