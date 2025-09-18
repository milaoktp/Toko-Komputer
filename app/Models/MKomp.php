<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MKomp extends Model
{
    use HasFactory;
    protected $table = 'datakomputer';
    protected $fillable = ['kode', 'merek', 'tipe', 'spesifikasi', 'harga', 'stok'];
}
