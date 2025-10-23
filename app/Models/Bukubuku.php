<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bukubuku extends Model
{
    use HasFactory;

    protected $table = 'bukubuku_tabel'; // nama tabel di database
    protected $primaryKey = 'id';        // primary key

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'harga',
        'tgl_terbit',
    ];
}
