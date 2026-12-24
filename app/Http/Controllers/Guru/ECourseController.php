<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanGuru;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ECourseController extends Controller
{
    /**
     * Memastikan user adalah guru dan mengambil profil guru.
     */
    private function getAuthenticatedGuru(): Guru
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'guru') {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pendidik.');
        }

        $guru = $user->guru;
        if (! $guru) {
            abort(403, 'Akses Ditolak: Data pengajar belum dikaitkan dengan akun Anda.');
        }

        return $guru;
    }

    /**
     * Verifikasi bahwa penugasan memang milik guru yang sedang login.
     */
    private function verifyPenugasan(Guru $guru, int $idPenugasan): PenugasanGuru
    {
        $penugasan = PenugasanGuru::where('id_penugasan', $idPenugasan)
            ->where('id_guru', $guru->id_guru)
            ->first();

        if (! $penugasan) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada kelas atau mata pelajaran ini.');
        }

        return $penugasan;
    }

    /**
     * Halaman Utama E-Course Guru:
     * Menampilkan ringkasan kelas yang diampu, materi terbaru, tugas aktif, dan tugas yang butuh penilaian.
     */
    public function index()
    {
        $guru = $this->getAuthenticatedGuru();
        $user = Auth::user();

        // Ambil seluruh penugasan guru ini
        $penugasanList = PenugasanGuru::with('kelas')
            ->where('id_guru', $guru->id_guru)
            ->get();

        $penugasanIds = $penugasanList->pluck('id_penugasan');

        // Statistik
        $totalMateri = Materi::whereIn('id_penugasan', $penugasanIds)->count();
        $totalTugas = Tugas::whereIn('id_penugasan', $penugasanIds)->count();
        $totalTugasPerluDinilai = PengumpulanTugas::whereHas('tugas', function ($q) use ($guru) {
            $q->where('id_guru', $guru->id_guru);
        })->where('status', 'dikumpulkan')->count();

        // Materi terbaru
        $recentMateri = Materi::with('kelas')
            ->whereIn('id_penugasan', $penugasanIds)
            ->latest()
            ->take(5)
            ->get();

        // Tugas aktif terbaru
        $recentTugas = Tugas::with(['kelas', 'pengumpulan'])
            ->whereIn('id_penugasan', $penugasanIds)
            ->latest()
            ->take(5)
            ->get();

        return view('guru.ecourse.index', compact(
            'user',
            'guru',
            'penugasanList',
            'totalMateri',
            'totalTugas',
            'totalTugasPerluDinilai',
            'recentMateri',
            'recentTugas'
        ));
    }

    /**
     * Daftar Semua Materi yang Diampu Guru
     */
    public function materi(Request $request)
    {
        $guru = $this->getAuthenticatedGuru();
        $user = Auth::user();

        $penugasanList = PenugasanGuru::with('kelas')
            ->where('id_guru', $guru->id_guru)
            ->get();

        $penugasanIds = $penugasanList->pluck('id_penugasan');

        $query = Materi::with(['kelas', 'penugasan'])
            ->whereIn('id_penugasan', $penugasanIds)
            ->latest();

        // Filter pencarian
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('mata_pelajaran', 'like', "%{$keyword}%");
            });
        }

        // Filter penugasan kelas
        if ($request->filled('penugasan')) {
            $query->where('id_penugasan', $request->penugasan);
        }

        $materiList = $query->paginate(10)->withQueryString();

        return view('guru.ecourse.materi.index', compact('user', 'guru', 'penugasanList', 'materiList'));
    }

    /**
     * Form Tambah Materi Baru
     */
    public function createMateri(Request $request)
    {
        $guru = $this->getAuthenticatedGuru();
        $user = Auth::user();

        $penugasanList = PenugasanGuru::with('kelas')
            ->where('id_guru', $guru->id_guru)
            ->get();

        if ($penugasanList->isEmpty()) {
            return redirect()->route('guru.ecourse.index')
                ->with('error', 'Anda belum memiliki kelas atau mata pelajaran yang ditugaskan.');
        }

        $selectedPenugasan = $request->penugasan ? $penugasanList->firstWhere('id_penugasan', $request->penugasan) : null;

        return view('guru.ecourse.materi.create', compact('user', 'guru', 'penugasanList', 'selectedPenugasan'));
    }

    /**
     * Simpan Materi Baru
     */
    public function storeMateri(Request $request)
    {
        $guru = $this->getAuthenticatedGuru();

        $validated = $request->validate([
            'id_penugasan' => 'required|exists:penugasan_guru,id_penugasan',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:dokumen,video,tautan',
            'berkas' => 'nullable|file|max:25600|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png,mp4',
            'tautan_eksternal' => 'nullable|url|max:500',
            'status' => 'required|in:publikasi,draft',
        ], [
            'id_penugasan.required' => 'Pilih penugasan kelas dan mata pelajaran.',
            'judul.required' => 'Judul materi pembelajaran wajib diisi.',
            'berkas.max' => 'Ukuran berkas materi maksimal 25 MB.',
            'tautan_eksternal.url' => 'Tautan harus berupa URL yang valid (diawali https://).',
        ]);

        $penugasan = $this->verifyPenugasan($guru, $validated['id_penugasan']);

        $filePath = null;
        $fileName = null;
        $fileSize = null;
        $fileType = null;

        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $filePath = $file->store('ecourse/materi', 'local');
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            $fileType = strtolower($file->getClientOriginalExtension());
        }

        Materi::create([
            'id_penugasan' => $penugasan->id_penugasan,
            'id_guru' => $guru->id_guru,
            'id_kelas' => $penugasan->id_kelas,
            'mata_pelajaran' => $penugasan->mata_pelajaran,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'tipe' => $validated['tipe'],
            'file_path' => $filePath,
            'nama_file_asli' => $fileName,
            'ukuran_file' => $fileSize,
            'tipe_file' => $fileType,
            'tautan_eksternal' => $validated['tautan_eksternal'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('guru.ecourse.materi.index')
            ->with('success', 'Materi pembelajaran berhasil ditambahkan dan tersedia untuk siswa.');
    }

    /**
     * Tampilkan Detail Materi Guru
     */
    public function showMateri(Materi $materi)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($materi->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada materi ini.');
        }

        $user = Auth::user();
        $materi->load(['kelas', 'penugasan']);

        return view('guru.ecourse.materi.show', compact('user', 'guru', 'materi'));
    }

    /**
     * Form Edit Materi
     */
    public function editMateri(Materi $materi)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($materi->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada materi ini.');
        }

        $user = Auth::user();
        $penugasanList = PenugasanGuru::with('kelas')
            ->where('id_guru', $guru->id_guru)
            ->get();

        return view('guru.ecourse.materi.edit', compact('user', 'guru', 'materi', 'penugasanList'));
    }

    /**
     * Perbarui Materi
     */
    public function updateMateri(Request $request, Materi $materi)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($materi->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada materi ini.');
        }

        $validated = $request->validate([
            'id_penugasan' => 'required|exists:penugasan_guru,id_penugasan',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:dokumen,video,tautan',
            'berkas' => 'nullable|file|max:25600|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png,mp4',
            'tautan_eksternal' => 'nullable|url|max:500',
            'status' => 'required|in:publikasi,draft',
        ]);

        $penugasan = $this->verifyPenugasan($guru, $validated['id_penugasan']);

        $materi->id_penugasan = $penugasan->id_penugasan;
        $materi->id_kelas = $penugasan->id_kelas;
        $materi->mata_pelajaran = $penugasan->mata_pelajaran;
        $materi->judul = $validated['judul'];
        $materi->deskripsi = $validated['deskripsi'];
        $materi->tipe = $validated['tipe'];
        $materi->tautan_eksternal = $validated['tautan_eksternal'] ?? null;
        $materi->status = $validated['status'];

        if ($request->hasFile('berkas')) {
            if ($materi->file_path && Storage::disk('local')->exists($materi->file_path)) {
                Storage::disk('local')->delete($materi->file_path);
            }

            $file = $request->file('berkas');
            $materi->file_path = $file->store('ecourse/materi', 'local');
            $materi->nama_file_asli = $file->getClientOriginalName();
            $materi->ukuran_file = $file->getSize();
            $materi->tipe_file = strtolower($file->getClientOriginalExtension());
        }

        $materi->save();

        return redirect()->route('guru.ecourse.materi.show', $materi)
            ->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    /**
     * Hapus Materi
     */
    public function destroyMateri(Materi $materi)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($materi->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada materi ini.');
        }

        if ($materi->file_path && Storage::disk('local')->exists($materi->file_path)) {
            Storage::disk('local')->delete($materi->file_path);
        }

        $materi->delete();

        return redirect()->route('guru.ecourse.materi.index')
            ->with('success', 'Materi pembelajaran berhasil dihapus.');
    }

    /**
     * Unduh File Materi
     */
    public function downloadMateri(Materi $materi)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($materi->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada materi ini.');
        }

        if (! $materi->file_path || ! Storage::disk('local')->exists($materi->file_path)) {
            abort(404, 'Berkas materi tidak ditemukan pada server.');
        }

        return Storage::disk('local')->download($materi->file_path, $materi->nama_file_asli);
    }

    /**
     * Daftar Semua Tugas yang Dikelola Guru
     */
    public function tugas(Request $request)
    {
        $guru = $this->getAuthenticatedGuru();
        $user = Auth::user();

        $penugasanList = PenugasanGuru::with('kelas')
            ->where('id_guru', $guru->id_guru)
            ->get();

        $penugasanIds = $penugasanList->pluck('id_penugasan');

        $query = Tugas::with(['kelas', 'pengumpulan'])
            ->whereIn('id_penugasan', $penugasanIds)
            ->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('mata_pelajaran', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('penugasan')) {
            $query->where('id_penugasan', $request->penugasan);
        }

        $tugasList = $query->paginate(10)->withQueryString();

        return view('guru.ecourse.tugas.index', compact('user', 'guru', 'penugasanList', 'tugasList'));
    }

    /**
     * Form Tambah Tugas Baru
     */
    public function createTugas(Request $request)
    {
        $guru = $this->getAuthenticatedGuru();
        $user = Auth::user();

        $penugasanList = PenugasanGuru::with('kelas')
            ->where('id_guru', $guru->id_guru)
            ->get();

        if ($penugasanList->isEmpty()) {
            return redirect()->route('guru.ecourse.index')
                ->with('error', 'Anda belum memiliki kelas atau mata pelajaran yang ditugaskan.');
        }

        $selectedPenugasan = $request->penugasan ? $penugasanList->firstWhere('id_penugasan', $request->penugasan) : null;

        return view('guru.ecourse.tugas.create', compact('user', 'guru', 'penugasanList', 'selectedPenugasan'));
    }

    /**
     * Simpan Tugas Baru
     */
    public function storeTugas(Request $request)
    {
        $guru = $this->getAuthenticatedGuru();

        $validated = $request->validate([
            'id_penugasan' => 'required|exists:penugasan_guru,id_penugasan',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'petunjuk' => 'nullable|string',
            'tenggat_waktu' => 'nullable|date',
            'poin_maksimal' => 'required|integer|min:10|max:100',
            'status' => 'required|in:aktif,ditutup',
            'berkas' => 'nullable|file|max:25600|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png',
        ], [
            'id_penugasan.required' => 'Pilih kelas dan mata pelajaran untuk tugas ini.',
            'judul.required' => 'Judul tugas wajib diisi.',
            'deskripsi.required' => 'Deskripsi atau instruksi tugas wajib diisi.',
        ]);

        $penugasan = $this->verifyPenugasan($guru, $validated['id_penugasan']);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $filePath = $file->store('ecourse/tugas_lampiran', 'local');
            $fileName = $file->getClientOriginalName();
        }

        Tugas::create([
            'id_penugasan' => $penugasan->id_penugasan,
            'id_guru' => $guru->id_guru,
            'id_kelas' => $penugasan->id_kelas,
            'mata_pelajaran' => $penugasan->mata_pelajaran,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'petunjuk' => $validated['petunjuk'] ?? null,
            'file_lampiran' => $filePath,
            'nama_file_lampiran' => $fileName,
            'tenggat_waktu' => $validated['tenggat_waktu'] ?? null,
            'poin_maksimal' => $validated['poin_maksimal'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('guru.ecourse.tugas.index')
            ->with('success', 'Tugas baru berhasil dibuat dan diterbitkan untuk siswa.');
    }

    /**
     * Tampilkan Detail Tugas & Daftar Pengumpulan Siswa
     */
    public function showTugas(Tugas $tugas)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada tugas ini.');
        }

        $user = Auth::user();
        $tugas->load(['kelas.siswa.user', 'pengumpulan.siswa.user']);

        // Siswa di kelas tersebut
        $siswaList = $tugas->kelas->siswa ?? collect();
        $pengumpulanMap = $tugas->pengumpulan->keyBy('id_siswa');

        return view('guru.ecourse.tugas.show', compact('user', 'guru', 'tugas', 'siswaList', 'pengumpulanMap'));
    }

    /**
     * Form Edit Tugas
     */
    public function editTugas(Tugas $tugas)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada tugas ini.');
        }

        $user = Auth::user();
        $penugasanList = PenugasanGuru::with('kelas')
            ->where('id_guru', $guru->id_guru)
            ->get();

        return view('guru.ecourse.tugas.edit', compact('user', 'guru', 'tugas', 'penugasanList'));
    }

    /**
     * Perbarui Tugas
     */
    public function updateTugas(Request $request, Tugas $tugas)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada tugas ini.');
        }

        $validated = $request->validate([
            'id_penugasan' => 'required|exists:penugasan_guru,id_penugasan',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'petunjuk' => 'nullable|string',
            'tenggat_waktu' => 'nullable|date',
            'poin_maksimal' => 'required|integer|min:10|max:100',
            'status' => 'required|in:aktif,ditutup',
            'berkas' => 'nullable|file|max:25600|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png',
        ]);

        $penugasan = $this->verifyPenugasan($guru, $validated['id_penugasan']);

        $tugas->id_penugasan = $penugasan->id_penugasan;
        $tugas->id_kelas = $penugasan->id_kelas;
        $tugas->mata_pelajaran = $penugasan->mata_pelajaran;
        $tugas->judul = $validated['judul'];
        $tugas->deskripsi = $validated['deskripsi'];
        $tugas->petunjuk = $validated['petunjuk'] ?? null;
        $tugas->tenggat_waktu = $validated['tenggat_waktu'] ?? null;
        $tugas->poin_maksimal = $validated['poin_maksimal'];
        $tugas->status = $validated['status'];

        if ($request->hasFile('berkas')) {
            if ($tugas->file_lampiran && Storage::disk('local')->exists($tugas->file_lampiran)) {
                Storage::disk('local')->delete($tugas->file_lampiran);
            }

            $file = $request->file('berkas');
            $tugas->file_lampiran = $file->store('ecourse/tugas_lampiran', 'local');
            $tugas->nama_file_lampiran = $file->getClientOriginalName();
        }

        $tugas->save();

        return redirect()->route('guru.ecourse.tugas.show', $tugas)
            ->with('success', 'Data tugas berhasil diperbarui.');
    }

    /**
     * Hapus Tugas
     */
    public function destroyTugas(Tugas $tugas)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada tugas ini.');
        }

        if ($tugas->file_lampiran && Storage::disk('local')->exists($tugas->file_lampiran)) {
            Storage::disk('local')->delete($tugas->file_lampiran);
        }

        $tugas->delete();

        return redirect()->route('guru.ecourse.tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Unduh Lampiran Tugas
     */
    public function downloadLampiranTugas(Tugas $tugas)
    {
        $guru = $this->getAuthenticatedGuru();
        if ($tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang pada tugas ini.');
        }

        if (! $tugas->file_lampiran || ! Storage::disk('local')->exists($tugas->file_lampiran)) {
            abort(404, 'Berkas lampiran tidak ditemukan pada server.');
        }

        return Storage::disk('local')->download($tugas->file_lampiran, $tugas->nama_file_lampiran);
    }

    /**
     * Tampilkan dan Berikan Penilaian pada Pengumpulan Siswa
     */
    public function showPengumpulan(PengumpulanTugas $pengumpulan)
    {
        $guru = $this->getAuthenticatedGuru();
        $pengumpulan->load(['tugas.kelas', 'siswa.user']);

        if ($pengumpulan->tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak berwenang menilai pengumpulan tugas ini.');
        }

        $user = Auth::user();

        return view('guru.ecourse.tugas.nilai', compact('user', 'guru', 'pengumpulan'));
    }

    /**
     * Simpan Nilai dan Catatan Guru untuk Siswa
     */
    public function nilaiPengumpulan(Request $request, PengumpulanTugas $pengumpulan)
    {
        $guru = $this->getAuthenticatedGuru();
        $pengumpulan->load('tugas');

        if ($pengumpulan->tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak berwenang menilai pengumpulan tugas ini.');
        }

        $maxPoint = $pengumpulan->tugas->poin_maksimal ?? 100;

        $validated = $request->validate([
            'nilai' => "required|integer|min:0|max:{$maxPoint}",
            'catatan_guru' => 'nullable|string',
        ], [
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.max' => "Nilai tidak boleh melebihi {$maxPoint}.",
        ]);

        $pengumpulan->update([
            'nilai' => $validated['nilai'],
            'catatan_guru' => $validated['catatan_guru'],
            'status' => 'dinilai',
            'dinilai_pada' => Carbon::now(),
        ]);

        return redirect()->route('guru.ecourse.tugas.show', $pengumpulan->id_tugas)
            ->with('success', 'Nilai dan umpan balik tugas siswa berhasil disimpan.');
    }

    /**
     * Unduh Berkas yang Dikumpulkan Siswa
     */
    public function downloadSubmission(PengumpulanTugas $pengumpulan)
    {
        $guru = $this->getAuthenticatedGuru();
        $pengumpulan->load('tugas');

        if ($pengumpulan->tugas->id_guru !== $guru->id_guru) {
            abort(403, 'Akses Ditolak: Anda tidak berwenang mengunduh berkas tugas ini.');
        }

        if (! $pengumpulan->file_path || ! Storage::disk('local')->exists($pengumpulan->file_path)) {
            abort(404, 'Berkas kiriman siswa tidak ditemukan pada server.');
        }

        return Storage::disk('local')->download($pengumpulan->file_path, $pengumpulan->nama_file_asli);
    }
}
