<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanGuru;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ECourseController extends Controller
{
    /**
     * Memastikan user adalah siswa dan mengambil profil siswa.
     */
    private function getAuthenticatedSiswa(): Siswa
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'siswa') {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang peserta didik.');
        }

        $siswa = $user->siswa;
        if (! $siswa || ! $siswa->id_kelas) {
            abort(403, 'Akses Ditolak: Profil data peserta didik atau penetapan kelas belum terdaftar.');
        }

        return $siswa;
    }

    /**
     * Halaman Utama E-Course Siswa:
     * Menampilkan informasi kelas siswa, materi terbaru, dan tugas yang harus dikerjakan.
     */
    public function index()
    {
        $siswa = $this->getAuthenticatedSiswa();
        $user = Auth::user();
        $kelas = $siswa->kelas;

        // Ambil daftar guru & mapel yang mengajar di kelas ini
        $pengajarList = PenugasanGuru::with('guru')
            ->where('id_kelas', $siswa->id_kelas)
            ->get();

        // Materi kelas siswa
        $recentMateri = Materi::with('guru')
            ->where('id_kelas', $siswa->id_kelas)
            ->where('status', 'publikasi')
            ->latest()
            ->take(6)
            ->get();

        // Tugas kelas siswa
        $recentTugas = Tugas::with('guru')
            ->where('id_kelas', $siswa->id_kelas)
            ->where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        // Peta pengumpulan tugas oleh siswa ini
        $pengumpulanMap = PengumpulanTugas::where('id_siswa', $siswa->id_siswa)
            ->whereIn('id_tugas', $recentTugas->pluck('id_tugas'))
            ->get()
            ->keyBy('id_tugas');

        // Hitung statistik
        $totalMateri = Materi::where('id_kelas', $siswa->id_kelas)->where('status', 'publikasi')->count();
        $totalTugas = Tugas::where('id_kelas', $siswa->id_kelas)->where('status', 'aktif')->count();
        $totalSudahDikumpul = PengumpulanTugas::where('id_siswa', $siswa->id_siswa)->count();

        return view('siswa.ecourse.index', compact(
            'user',
            'siswa',
            'kelas',
            'pengajarList',
            'recentMateri',
            'recentTugas',
            'pengumpulanMap',
            'totalMateri',
            'totalTugas',
            'totalSudahDikumpul'
        ));
    }

    /**
     * Daftar Semua Materi Pelajaran Kelas Siswa
     */
    public function materi(Request $request)
    {
        $siswa = $this->getAuthenticatedSiswa();
        $user = Auth::user();
        $kelas = $siswa->kelas;

        $query = Materi::with('guru')
            ->where('id_kelas', $siswa->id_kelas)
            ->where('status', 'publikasi')
            ->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('mata_pelajaran', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('mapel')) {
            $query->where('mata_pelajaran', $request->mapel);
        }

        $materiList = $query->paginate(12)->withQueryString();

        // Daftar mata pelajaran unik di kelas ini
        $mapelList = PenugasanGuru::where('id_kelas', $siswa->id_kelas)
            ->pluck('mata_pelajaran')
            ->unique();

        return view('siswa.ecourse.materi.index', compact('user', 'siswa', 'kelas', 'materiList', 'mapelList'));
    }

    /**
     * Tampilkan Detail Materi Siswa
     */
    public function showMateri(Materi $materi)
    {
        $siswa = $this->getAuthenticatedSiswa();

        // Otorisasi: Siswa hanya boleh membuka materi kelasnya sendiri
        if ($materi->id_kelas !== $siswa->id_kelas) {
            abort(403, 'Akses Ditolak: Materi pembelajaran ini tidak diperuntukkan bagi kelas Anda.');
        }

        if ($materi->status !== 'publikasi') {
            abort(404, 'Materi ini sedang tidak dipublikasikan.');
        }

        $user = Auth::user();
        $materi->load('guru');

        return view('siswa.ecourse.materi.show', compact('user', 'siswa', 'materi'));
    }

    /**
     * Unduh Berkas Materi oleh Siswa
     */
    public function downloadMateri(Materi $materi)
    {
        $siswa = $this->getAuthenticatedSiswa();

        if ($materi->id_kelas !== $siswa->id_kelas) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengunduh materi ini.');
        }

        if (! $materi->file_path || ! Storage::disk('local')->exists($materi->file_path)) {
            abort(404, 'Berkas materi tidak ditemukan pada server.');
        }

        return Storage::disk('local')->download($materi->file_path, $materi->nama_file_asli);
    }

    /**
     * Daftar Semua Tugas Kelas Siswa
     */
    public function tugas(Request $request)
    {
        $siswa = $this->getAuthenticatedSiswa();
        $user = Auth::user();
        $kelas = $siswa->kelas;

        $query = Tugas::with('guru')
            ->where('id_kelas', $siswa->id_kelas)
            ->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('mata_pelajaran', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('mapel')) {
            $query->where('mata_pelajaran', $request->mapel);
        }

        $tugasList = $query->paginate(10)->withQueryString();

        $pengumpulanMap = PengumpulanTugas::where('id_siswa', $siswa->id_siswa)
            ->whereIn('id_tugas', $tugasList->pluck('id_tugas'))
            ->get()
            ->keyBy('id_tugas');

        $mapelList = PenugasanGuru::where('id_kelas', $siswa->id_kelas)
            ->pluck('mata_pelajaran')
            ->unique();

        return view('siswa.ecourse.tugas.index', compact('user', 'siswa', 'kelas', 'tugasList', 'pengumpulanMap', 'mapelList'));
    }

    /**
     * Tampilkan Detail Tugas & Form Pengumpulan
     */
    public function showTugas(Tugas $tugas)
    {
        $siswa = $this->getAuthenticatedSiswa();

        // Otorisasi: Siswa hanya boleh membuka tugas kelasnya sendiri
        if ($tugas->id_kelas !== $siswa->id_kelas) {
            abort(403, 'Akses Ditolak: Tugas ini tidak ditujukan untuk kelas Anda.');
        }

        $user = Auth::user();
        $tugas->load('guru');

        // Cek apakah siswa sudah mengumpulkan
        $pengumpulan = PengumpulanTugas::where('id_tugas', $tugas->id_tugas)
            ->where('id_siswa', $siswa->id_siswa)
            ->first();

        return view('siswa.ecourse.tugas.show', compact('user', 'siswa', 'tugas', 'pengumpulan'));
    }

    /**
     * Unduh Lampiran Soal / Instruksi Tugas oleh Siswa
     */
    public function downloadLampiranTugas(Tugas $tugas)
    {
        $siswa = $this->getAuthenticatedSiswa();

        if ($tugas->id_kelas !== $siswa->id_kelas) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengunduh lampiran tugas ini.');
        }

        if (! $tugas->file_lampiran || ! Storage::disk('local')->exists($tugas->file_lampiran)) {
            abort(404, 'Berkas lampiran tugas tidak ditemukan pada server.');
        }

        return Storage::disk('local')->download($tugas->file_lampiran, $tugas->nama_file_lampiran);
    }

    /**
     * Kirim / Kumpulkan Tugas oleh Siswa
     */
    public function submitTugas(Request $request, Tugas $tugas)
    {
        $siswa = $this->getAuthenticatedSiswa();

        if ($tugas->id_kelas !== $siswa->id_kelas) {
            abort(403, 'Akses Ditolak: Tugas ini tidak ditujukan untuk kelas Anda.');
        }

        if ($tugas->status !== 'aktif') {
            return back()->with('error', 'Tugas ini telah ditutup dan tidak menerima pengumpulan lagi.');
        }

        $validated = $request->validate([
            'catatan_siswa' => 'nullable|string',
            'berkas' => 'nullable|file|max:20480|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png',
        ], [
            'berkas.max' => 'Ukuran berkas tugas maksimal 20 MB.',
            'berkas.mimes' => 'Format berkas harus PDF, Word, Excel, PPT, ZIP, atau Gambar.',
        ]);

        if (empty($validated['catatan_siswa']) && ! $request->hasFile('berkas')) {
            return back()->with('error', 'Silakan masukkan catatan jawaban atau unggah berkas tugas Anda.');
        }

        // Cek apakah sudah pernah kumpul
        $pengumpulan = PengumpulanTugas::where('id_tugas', $tugas->id_tugas)
            ->where('id_siswa', $siswa->id_siswa)
            ->first();

        $filePath = $pengumpulan ? $pengumpulan->file_path : null;
        $fileName = $pengumpulan ? $pengumpulan->nama_file_asli : null;
        $fileSize = $pengumpulan ? $pengumpulan->ukuran_file : null;
        $fileType = $pengumpulan ? $pengumpulan->tipe_file : null;

        if ($request->hasFile('berkas')) {
            // Hapus file lama jika ada
            if ($filePath && Storage::disk('local')->exists($filePath)) {
                Storage::disk('local')->delete($filePath);
            }

            $file = $request->file('berkas');
            $filePath = $file->store('ecourse/pengumpulan_siswa', 'local');
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $fileType = strtolower($file->getClientOriginalExtension());
        }

        // Tentukan apakah terlambat
        $isLate = false;
        if ($tugas->tenggat_waktu && Carbon::now()->isAfter($tugas->tenggat_waktu)) {
            $isLate = true;
        }

        $status = $isLate ? 'terlambat' : 'dikumpulkan';

        // Jika sudah pernah dinilai guru, pertahankan status dinilai
        if ($pengumpulan && $pengumpulan->status === 'dinilai') {
            $status = 'dinilai';
        }

        PengumpulanTugas::updateOrCreate(
            [
                'id_tugas' => $tugas->id_tugas,
                'id_siswa' => $siswa->id_siswa,
            ],
            [
                'catatan_siswa' => $validated['catatan_siswa'],
                'file_path' => $filePath,
                'nama_file_asli' => $fileName,
                'ukuran_file' => $fileSize,
                'tipe_file' => $fileType,
                'status' => $status,
            ]
        );

        return redirect()->route('siswa.ecourse.tugas.show', $tugas)
            ->with('success', 'Tugas Anda berhasil dikumpulkan.');
    }

    /**
     * Unduh Berkas Tugas Sendiri yang Telah Dikumpulkan
     */
    public function downloadMySubmission(PengumpulanTugas $pengumpulan)
    {
        $siswa = $this->getAuthenticatedSiswa();

        // Otorisasi ketat: Siswa dilarang mengunduh berkas pengumpulan milik siswa lain
        if ($pengumpulan->id_siswa !== $siswa->id_siswa) {
            abort(403, 'Akses Ditolak: Anda tidak diizinkan mengakses berkas pengumpulan siswa lain.');
        }

        if (! $pengumpulan->file_path || ! Storage::disk('local')->exists($pengumpulan->file_path)) {
            abort(404, 'Berkas kiriman Anda tidak ditemukan pada server.');
        }

        return Storage::disk('local')->download($pengumpulan->file_path, $pengumpulan->nama_file_asli);
    }
}
