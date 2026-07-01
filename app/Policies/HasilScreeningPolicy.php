<?php

namespace App\Policies;

use App\Models\HasilScreening;
use App\Models\User;
use Illuminate\Auth\Access\Response;

// =========================================================================
// [FITUR SECURITY - AUTHORIZATION POLICY]
// Policy ini memastikan bahwa setiap user hanya bisa mengakses
// data hasil screening miliknya sendiri.
// Jika user mencoba melihat hasil orang lain via URL, akan ditolak (403).
// =========================================================================
class HasilScreeningPolicy
{
    /**
     * Menentukan apakah user boleh MELIHAT sebuah hasil screening.
     * Hanya pemilik data yang diizinkan.
     */
    public function view(User $user, HasilScreening $hasilScreening): bool
    {
        return $user->id_user === $hasilScreening->id_user;
    }

    /**
     * Menentukan apakah user boleh MENGHAPUS sebuah hasil screening.
     * Hanya pemilik data yang diizinkan.
     */
    public function delete(User $user, HasilScreening $hasilScreening): bool
    {
        return $user->id_user === $hasilScreening->id_user;
    }
}
