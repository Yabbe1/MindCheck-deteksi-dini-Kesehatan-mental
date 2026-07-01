<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\KategoriMental;
use App\Models\Probabilitas;
use App\Models\HasilScreening;
use App\Models\User;
use App\Models\Solusi;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;

class ScreeningController extends Controller
{
    // Menampilkan Halaman Input Data Diri
    public function index()
    {
        return view('screening.step1');
    }

    // Menyimpan Data Diri ke Session & Set Cookie
    public function storeDataDiri(\App\Http\Requests\DataDiriRequest $request)
    {
        // Validasi input sudah dilakukan oleh DataDiriRequest (FormRequest)
        $validated = $request->validated();

        // Simpan data ke session (memori sementara)
        session(['data_diri' => $validated]);

        // [FITUR COOKIE]: Buat cookie 'user_name' selama 60 menit untuk mengingat nama
        $cookie = cookie('user_name', $validated['nama_lengkap'], 60);

        // Lanjut ke halaman Gejala dengan membawa Cookie tersebut
        return redirect()->route('screening.gejala')->withCookie($cookie);
    }

    // Menampilkan Halaman Gejala
    public function viewGejala()
    {
        // Ambil semua data dari tabel 'gejala'
        $daftar_gejala = Gejala::all();

        // Kirim datanya ke tampilan (view) step 2
        return view('screening.step2', compact('daftar_gejala'));
    }

    // Menampilkan Hasil
    public function showResult($id)
    {
        // Ambil data hasil screening berdasarkan ID
        $hasil = HasilScreening::with('user')->findOrFail($id);

        // =========================================================================
        // [FITUR SECURITY - AUTHORIZATION]: Policy untuk memastikan user
        // hanya bisa melihat hasil screening miliknya sendiri
        // =========================================================================
        $this->authorize('view', $hasil);

        // Ambil data solusi yang cocok dengan kategori hasil
        $kategori = KategoriMental::where('nama_kategori', $hasil->hasil_kategori)->first();
        
        // Ambil saran solusi dari tabel 'solusi' jika ada
        $solusi = Solusi::where('id_kategori', $kategori->id_kategori ?? 0)->get();

        return view('screening.result', compact('hasil', 'solusi', 'kategori'));
    }

    // =========================================================================
    // [FITUR BARU]: Halaman Riwayat Screening
    // User hanya melihat riwayat miliknya sendiri
    // =========================================================================
    public function riwayat()
    {
        $riwayat = HasilScreening::where('id_user', Auth::user()->id_user)
                    ->orderBy('tanggal', 'desc')
                    ->get();

        return view('screening.riwayat', compact('riwayat'));
    }
    
    public function processDiagnosa(Request $request)
    {
        // 1. Ambil Data User dari Session (yang diisi di Langkah 1)
        $dataDiri = session('data_diri');
        if (!$dataDiri) {
            return redirect()->route('screening.index')->with('error', 'Data diri hilang, silakan isi ulang.');
        }

        // =========================================================================
        // [FITUR SECURITY]: Menggunakan user yang sedang login
        // Tidak perlu membuat user baru lagi, cukup update data diri-nya
        // =========================================================================
        $user = Auth::user();
        $user->umur = $dataDiri['umur'];
        $user->jenis_kelamin = $dataDiri['jenis_kelamin'];
        $user->save();

        // 3. Ambil Jawaban User dari Form
        // Array jawaban: [id_gejala => nilai_bobot]
        $jawabanUser = $request->input('jawaban');

        // 4. Mulai Hitung Naive Bayes
        $kategoriList = KategoriMental::all();
        $hasilHitungan = [];

        foreach ($kategoriList as $kategori) {
            $probabilitasAkhir = 0.5; 

            foreach ($jawabanUser as $idGejala => $nilaiBobot) {
                if ($nilaiBobot > 0) {
                    $dataLatih = Probabilitas::where('id_gejala', $idGejala)
                                           ->where('id_kategori', $kategori->id_kategori)
                                           ->first();

                    if ($dataLatih) {
                        $probabilitasAkhir *= ($dataLatih->nilai_probabilitas * $nilaiBobot); 
                    } else {
                        $probabilitasAkhir *= 0.1; 
                    }
                }
            }
            
            $hasilHitungan[$kategori->nama_kategori] = $probabilitasAkhir;
        }

        // 5. Tentukan Pemenang (Nilai Tertinggi)
        arsort($hasilHitungan);
        
        $kategoriTerpilih = array_key_first($hasilHitungan); 
        $skorTertinggi = reset($hasilHitungan); 

        $totalSkor = array_sum($hasilHitungan);
        $persentase = $totalSkor > 0 ? ($skorTertinggi / $totalSkor) * 100 : 0;
        
        // 6. Simpan ke Tabel Riwayat (hasil_screening)
        $hasil = new HasilScreening();
        $hasil->id_user = $user->id_user; 
        $hasil->hasil_kategori = $kategoriTerpilih;
        $hasil->skor_probabilitas = round($persentase, 2); 
        $hasil->tanggal = now();
        $hasil->save();

        // =========================================================================
        // [PENERAPAN FITUR BARU]: FLASH SESSION & FORGET SESSION
        // =========================================================================
        
        // A. Menyimpan notifikasi sukses ke Flash Session
        session()->flash('status', 'Diagnosis berhasil dihitung!');

        // B. Menghapus session data_diri karena proses sudah selesai
        session()->forget('data_diri');

        // 7. Redirect ke Halaman Hasil
        return redirect()->route('screening.result', ['id' => $hasil->id_screening]);
    }
}