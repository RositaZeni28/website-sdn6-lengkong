<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\KategoriDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    /**
     * Memeriksa otorisasi umum arsip:
     * Siswa ditolak total dari seluruh fitur dan berkas arsip.
     */
    private function checkArchiveAccess(): void
    {
        $user = Auth::user();

        if (! $user || $user->role === 'siswa') {
            abort(403, 'Akses Ditolak: Peserta didik tidak memiliki izin untuk mengakses modul Arsip Dokumen.');
        }
    }

    /**
     * Memeriksa otorisasi kelola (Tambah, Edit, Hapus):
     * Hanya Admin dan Kepala Sekolah yang memiliki akses.
     */
    private function checkManagementAccess(): void
    {
        $user = Auth::user();

        if (! $user || ! in_array($user->role, ['admin', 'kepala_sekolah'], true)) {
            abort(403, 'Akses Ditolak: Peran akun Anda ('.($user->role ?? 'guest').') hanya memiliki hak untuk melihat dan mengunduh dokumen.');
        }
    }

    /**
     * Menampilkan daftar arsip dokumen (Admin, Kepala Sekolah, dan Guru).
     */
    public function index(Request $request)
    {
        $this->checkArchiveAccess();

        $query = Dokumen::with(['kategori', 'user'])->latest();

        // Filter kata kunci
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('nomor_dokumen', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->where('tahun_dokumen', $request->tahun);
        }

        $dokumenList = $query->paginate(10)->withQueryString();
        $kategoriList = KategoriDokumen::withCount('dokumen')->get();
        $tahunList = Dokumen::select('tahun_dokumen')
            ->distinct()
            ->whereNotNull('tahun_dokumen')
            ->orderBy('tahun_dokumen', 'desc')
            ->pluck('tahun_dokumen');

        $userRole = Auth::user()->role;
        $canManage = in_array($userRole, ['admin', 'kepala_sekolah'], true);

        return view('dokumen.index', compact('dokumenList', 'kategoriList', 'tahunList', 'canManage', 'userRole'));
    }

    /**
     * Form tambah dokumen (Hanya Admin & Kepala Sekolah).
     */
    public function create()
    {
        $this->checkArchiveAccess();
        $this->checkManagementAccess();

        $kategoriList = KategoriDokumen::orderBy('nama_kategori')->get();

        return view('dokumen.create', compact('kategoriList'));
    }

    /**
     * Simpan dokumen baru yang diunggah (Hanya Admin & Kepala Sekolah).
     */
    public function store(Request $request)
    {
        $this->checkArchiveAccess();
        $this->checkManagementAccess();

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'id_kategori' => ['required', 'exists:kategori_dokumen,id_kategori'],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'tahun_dokumen' => ['nullable', 'digits:4'],
            'deskripsi' => ['nullable', 'string'],
            'berkas' => ['required', 'file', 'max:25600', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png'],
        ], [
            'judul.required' => 'Judul dokumen wajib diisi.',
            'id_kategori.required' => 'Pilih kategori dokumen.',
            'berkas.required' => 'Berkas dokumen wajib diunggah.',
            'berkas.max' => 'Ukuran berkas maksimal 25 MB.',
            'berkas.mimes' => 'Format berkas harus PDF, Word, Excel, PPT, ZIP, atau Gambar.',
        ]);

        $file = $request->file('berkas');
        $storedPath = $file->store('dokumen', 'local');

        Dokumen::create([
            'id_kategori' => $validated['id_kategori'],
            'id_user' => Auth::id(),
            'judul' => $validated['judul'],
            'nomor_dokumen' => $validated['nomor_dokumen'] ?? null,
            'tahun_dokumen' => $validated['tahun_dokumen'] ?? date('Y'),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'nama_file_asli' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'tipe_file' => strtolower($file->getClientOriginalExtension()),
            'ukuran_file' => $file->getSize(),
            'jumlah_unduhan' => 0,
        ]);

        return redirect()->route('arsip.index')
            ->with('success', 'Dokumen berhasil diunggah dan disimpan ke dalam arsip.');
    }

    /**
     * Menampilkan detail dokumen (Admin, Kepala Sekolah, dan Guru).
     */
    public function show(Dokumen $dokumen)
    {
        $this->checkArchiveAccess();

        $canManage = in_array(Auth::user()->role, ['admin', 'kepala_sekolah'], true);

        return view('dokumen.show', compact('dokumen', 'canManage'));
    }

    /**
     * Form edit dokumen (Hanya Admin & Kepala Sekolah).
     */
    public function edit(Dokumen $dokumen)
    {
        $this->checkArchiveAccess();
        $this->checkManagementAccess();

        $kategoriList = KategoriDokumen::orderBy('nama_kategori')->get();

        return view('dokumen.edit', compact('dokumen', 'kategoriList'));
    }

    /**
     * Perbarui data dokumen (Hanya Admin & Kepala Sekolah).
     */
    public function update(Request $request, Dokumen $dokumen)
    {
        $this->checkArchiveAccess();
        $this->checkManagementAccess();

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'id_kategori' => ['required', 'exists:kategori_dokumen,id_kategori'],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'tahun_dokumen' => ['nullable', 'digits:4'],
            'deskripsi' => ['nullable', 'string'],
            'berkas' => ['nullable', 'file', 'max:25600', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png'],
        ], [
            'judul.required' => 'Judul dokumen wajib diisi.',
            'id_kategori.required' => 'Pilih kategori dokumen.',
            'berkas.max' => 'Ukuran berkas maksimal 25 MB.',
            'berkas.mimes' => 'Format berkas harus PDF, Word, Excel, PPT, ZIP, atau Gambar.',
        ]);

        $dokumen->judul = $validated['judul'];
        $dokumen->id_kategori = $validated['id_kategori'];
        $dokumen->nomor_dokumen = $validated['nomor_dokumen'] ?? null;
        $dokumen->tahun_dokumen = $validated['tahun_dokumen'] ?? $dokumen->tahun_dokumen;
        $dokumen->deskripsi = $validated['deskripsi'] ?? null;

        if ($request->hasFile('berkas')) {
            if ($dokumen->file_path && Storage::disk('local')->exists($dokumen->file_path)) {
                Storage::disk('local')->delete($dokumen->file_path);
            }

            $file = $request->file('berkas');
            $dokumen->nama_file_asli = $file->getClientOriginalName();
            $dokumen->tipe_file = strtolower($file->getClientOriginalExtension());
            $dokumen->ukuran_file = $file->getSize();
            $dokumen->file_path = $file->store('dokumen', 'local');
        }

        $dokumen->save();

        return redirect()->route('arsip.show', $dokumen)
            ->with('success', 'Data dokumen berhasil diperbarui.');
    }

    /**
     * Hapus arsip dokumen beserta file fisiknya (Hanya Admin & Kepala Sekolah).
     */
    public function destroy(Dokumen $dokumen)
    {
        $this->checkArchiveAccess();
        $this->checkManagementAccess();

        if ($dokumen->file_path && Storage::disk('local')->exists($dokumen->file_path)) {
            Storage::disk('local')->delete($dokumen->file_path);
        }

        $dokumen->delete();

        return redirect()->route('arsip.index')
            ->with('success', 'Dokumen berhasil dihapus dari arsip sekolah.');
    }

    /**
     * Unduh file arsip secara aman (Admin, Kepala Sekolah, dan Guru).
     */
    public function download(Dokumen $dokumen)
    {
        $this->checkArchiveAccess();

        if (! $dokumen->file_path || ! Storage::disk('local')->exists($dokumen->file_path)) {
            abort(404, 'Berkas fisik dokumen tidak ditemukan di server.');
        }

        $dokumen->increment('jumlah_unduhan');

        return Storage::disk('local')->download($dokumen->file_path, $dokumen->nama_file_asli);
    }

    /**
     * Pratinjau berkas secara inline di browser (Admin, Kepala Sekolah, dan Guru).
     */
    public function preview(Dokumen $dokumen)
    {
        $this->checkArchiveAccess();

        if (! $dokumen->file_path || ! Storage::disk('local')->exists($dokumen->file_path)) {
            abort(404, 'Berkas fisik dokumen tidak ditemukan.');
        }

        $mimeType = Storage::disk('local')->mimeType($dokumen->file_path);
        $fileStream = Storage::disk('local')->readStream($dokumen->file_path);

        return response()->stream(function () use ($fileStream) {
            fpassthru($fileStream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$dokumen->nama_file_asli.'"',
        ]);
    }
}
