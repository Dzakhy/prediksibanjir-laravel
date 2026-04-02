<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gejala extends Model
{
    use HasFactory;

    protected $table = 'gejala';
    protected $primaryKey = 'id_gejala';
    public $timestamps = true;

    protected $fillable = [
        'kode',
        'kondisi',
        'kategori',
        'is_deleted',
    ];
    public function aturans()
        {
            return $this->belongsToMany(Aturan::class, 'aturan_gejala', 'gejala_id', 'aturan_id');
        }
}
