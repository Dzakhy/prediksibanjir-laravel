<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Klasifikasi extends Model
{
    protected $table = 'klasifikasi';
    protected $primaryKey = 'id_klasifikasi';
    public $incrementing = false; // karena primary key bukan integer
    protected $keyType = 'string';

    protected $fillable = ['id_klasifikasi', 'nama_klasifikasi', 'deskripsi'];
}
