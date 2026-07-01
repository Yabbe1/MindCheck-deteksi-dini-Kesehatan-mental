<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriMental extends Model
{
    use HasFactory;
    
    // Memberi tahu Laravel nama tabel yang benar di database
    protected $table = 'kategori_mental';
}