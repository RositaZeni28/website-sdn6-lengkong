<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class DokumentasiPublikController extends Controller
{
    /**
     * Halaman galeri & arsip dokumentasi sekolah untuk publik.
     * Hanya menampilkan dokumentasi yang berstatus 'published'.
     */
    public function index(Request $request)
    {
        $query = Dokumentasi::published()
            ->latest('tanggal_kegiatan')
            ->latest('id_dokumentasi');

        // Pencarian kata kunci
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('ringkasan', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $dokumentasiList = $query->paginate(9)->withQueryString();

        $kategoriList = ['Kegiatan', 'Prestasi', 'Akademik', 'Ekstrakurikuler', 'Fasilitas', 'Umum'];

        return view('pages.dokumentasi.index', compact('dokumentasiList', 'kategoriList'));
    }

    /**
     * Halaman detail dokumentasi untuk publik.
     * Dokumentasi berstatus 'draft' DITOLAK secara tegas (404)
     * meskipun pengunjung mengetahui URL detailnya.
     */
    public function show(string $slug)
    {
        $dokumentasi = Dokumentasi::where('slug', $slug)->first();

        // Keamanan: Tolak jika tidak ditemukan atau berstatus draft
        if (! $dokumentasi || $dokumentasi->status !== 'published') {
            abort(404, 'Dokumentasi tidak ditemukan atau belum dipublikasikan untuk umum.');
        }

        // Tambah jumlah tayangan
        $dokumentasi->increment('views_count');

        // Dokumentasi terkait (kategori sama atau terbaru lainnya)
        $terkait = Dokumentasi::published()
            ->where('id_dokumentasi', '!=', $dokumentasi->id_dokumentasi)
            ->latest('tanggal_kegiatan')
            ->take(3)
            ->get();

        return view('pages.dokumentasi.show', compact('dokumentasi', 'terkait'));
    }
}
