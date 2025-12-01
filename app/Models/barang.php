<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Migration created table 'barang_tabel' so use that explicitly
    protected $table = 'barang_tabel';

    protected $fillable = ['kode_barang', 'nama_barang', 'harga'];
}
