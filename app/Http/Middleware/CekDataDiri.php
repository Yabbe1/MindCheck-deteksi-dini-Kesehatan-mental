<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekDataDiri
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Memeriksa apakah session 'data_diri' sudah diisi dari Langkah 1
        if (!$request->session()->has('data_diri')) {
            
            // Jika belum ada session data_diri, cegat dan kembalikan ke halaman form awal
            return redirect()->route('screening.index')
                ->with('error', 'Silakan isi data diri terlebih dahulu sebelum memilih gejala!');
        }

        // Jika session ada, izinkan request melanjutkan perjalanan ke Controller
        return $next($request);
    }
}