<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilScreening extends Model
{
    use HasFactory;

    // Memberi tahu Laravel nama tabel yang benar
    protected $table = 'hasil_screening';
    
    // Memberi tahu nama Primary Key (karena bukan sekadar 'id')
    protected $primaryKey = 'id_screening';

    // Matikan fitur timestamp otomatis jika tabel tidak punya created_at/updated_at
    public $timestamps = false; 
    // (Tapi karena tabel kamu punya kolom 'tanggal', kita atur manual di controller tadi, jadi aman)

    // PENTING: Relasi ke Tabel User
    // Ini supaya di halaman hasil kita bisa panggil: $hasil->user->nama_lengkap
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}