<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumentasiController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengakses controller ini.
     * Guru, siswa, dan peran lainnya ditolak secara tegas (403).
     */
    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'admin') {
            abort(403, 'Akses Ditolak: Hanya Administrator yang berwenang mengelola dokumentasi sekolah.');
        }
    }

    /**
     * Menghapus berkas gambar secara aman dari storage public.
     * Berkas HANYA dihapus jika tidak ada dokumentasi lain yang menggunakannya.
     */
    private function safeDeleteFile(?string $filePath, ?int $currentDokumentasiId = null): void
    {
        if (empty($filePath)) {
            return;
        }

        // Cek apakah file ini masih digunakan oleh dokumentasi lain
        $isStillUsed = Dokumentasi::where('gambar', $filePath)
            ->when($currentDokumentasiId, function ($query) use ($currentDokumentasiId) {
                $query->where('id_dokumentasi', '!=', $currentDokumentasiId);
            })
            ->exists();

        // Hanya hapus jika sudah tidak ada satupun dokumentasi yang merujuk berkas ini
        if (! $isStillUsed && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }

    /**
     * Generate slug yang unik untuk URL dokumentasi.
     */
    private function generateUniqueSlug(string $judul, ?int $currentDokumentasiId = null): string
    {
        $baseSlug = Str::slug($judul);
        if (empty($baseSlug)) {
            $baseSlug = 'dokumentasi';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Dokumentasi::where('slug', $slug)
                ->when($currentDokumentasiId, function ($query) use ($currentDokumentasiId) {
                    $query->where('id_dokumentasi', '!=', $currentDokumentasiId);
                })
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Daftar dokumentasi dengan fitur pencarian dan filter status/kategori.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Dokumentasi::with('user')->latest('tanggal_kegiatan')->latest('id_dokumentasi');

        // Pencarian judul atau deskripsi
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('ringkasan', 'like', "%{$keyword}%");
            });
        }

        // Filter status (published / draft)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $dokumentasiList = $query->paginate(12)->withQueryString();

        // Statistik ringkas
        $totalDokumentasi = Dokumentasi::count();
        $totalPublished = Dokumentasi::where('status', 'published')->count();
        $totalDraft = Dokumentasi::where('status', 'draft')->count();

        $kategoriList = ['Kegiatan', 'Prestasi', 'Akademik', 'Ekstrakurikuler', 'Fasilitas', 'Umum'];

        return view('admin.dokumentasi.index', compact(
            'dokumentasiList',
            'totalDokumentasi',
            'totalPublished',
            'totalDraft',
            'kategoriList'
        ));
    }

    /**
     * Form tambah dokumentasi baru.
     */
    public function create()
    {
        $this->authorizeAdmin();

        $kategoriList = ['Kegiatan', 'Prestasi', 'Akademik', 'Ekstrakurikuler', 'Fasilitas', 'Umum'];

        return view('admin.dokumentasi.create', compact('kategoriList'));
    }

    /**
     * Simpan dokumentasi baru ke database & storage Laravel.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'tanggal_kegiatan' => ['required', 'date'],
            'gambar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // Max 5MB
            'caption_gambar' => ['nullable', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ], [
            'judul.required' => 'Judul dokumentasi wajib diisi.',
            'kategori.required' => 'Kategori dokumentasi wajib dipilih.',
            'tanggal_kegiatan.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'gambar.required' => 'Foto atau gambar dokumentasi wajib diunggah.',
            'gambar.image' => 'Berkas yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal adalah 5 MB.',
            'deskripsi.required' => 'Deskripsi kegiatan dokumentasi wajib diisi.',
            'status.in' => 'Status dokumentasi harus berupa Draft atau Dipublikasikan.',
        ]);

        // Simpan gambar secara aman di disk public Laravel
        $imagePath = $request->file('gambar')->store('dokumentasi', 'public');

        // Generate slug unik
        $slug = $this->generateUniqueSlug($validated['judul']);

        $dokumentasi = Dokumentasi::create([
            'id_user' => Auth::id(),
            'judul' => $validated['judul'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
            'gambar' => $imagePath,
            'caption_gambar' => $validated['caption_gambar'] ?? null,
            'ringkasan' => $validated['ringkasan'] ?? Str::limit(strip_tags($validated['deskripsi']), 130),
            'deskripsi' => $validated['deskripsi'],
            'status' => $validated['status'],
            'views_count' => 0,
        ]);

        return redirect()->route('admin.dokumentasi.show', $dokumentasi->id_dokumentasi)
            ->with('success', 'Dokumentasi berhasil ditambahkan dengan status '.($dokumentasi->status === 'published' ? 'Dipublikasikan' : 'Draft').'.');
    }

    /**
     * Tampilkan detail dokumentasi di panel Admin.
     */
    public function show(Dokumentasi $dokumentasi)
    {
        $this->authorizeAdmin();

        $dokumentasi->load('user');

        return view('admin.dokumentasi.show', compact('dokumentasi'));
    }

    /**
     * Form edit dokumentasi.
     */
    public function edit(Dokumentasi $dokumentasi)
    {
        $this->authorizeAdmin();

        $kategoriList = ['Kegiatan', 'Prestasi', 'Akademik', 'Ekstrakurikuler', 'Fasilitas', 'Umum'];

        return view('admin.dokumentasi.edit', compact('dokumentasi', 'kategoriList'));
    }

    /**
     * Perbarui data dokumentasi.
     */
    public function update(Request $request, Dokumentasi $dokumentasi)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'tanggal_kegiatan' => ['required', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // Max 5MB
            'caption_gambar' => ['nullable', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'deskripsi' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ], [
            'judul.required' => 'Judul dokumentasi wajib diisi.',
            'kategori.required' => 'Kategori dokumentasi wajib dipilih.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'gambar.image' => 'Berkas yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal adalah 5 MB.',
            'deskripsi.required' => 'Deskripsi dokumentasi wajib diisi.',
            'status.in' => 'Status dokumentasi harus berupa Draft atau Dipublikasikan.',
        ]);

        // Perbarui slug jika judul berubah
        if ($dokumentasi->judul !== $validated['judul']) {
            $dokumentasi->slug = $this->generateUniqueSlug($validated['judul'], $dokumentasi->id_dokumentasi);
        }

        $dokumentasi->judul = $validated['judul'];
        $dokumentasi->kategori = $validated['kategori'];
        $dokumentasi->tanggal_kegiatan = $validated['tanggal_kegiatan'];
        $dokumentasi->caption_gambar = $validated['caption_gambar'] ?? null;
        $dokumentasi->ringkasan = $validated['ringkasan'] ?? Str::limit(strip_tags($validated['deskripsi']), 130);
        $dokumentasi->deskripsi = $validated['deskripsi'];
        $dokumentasi->status = $validated['status'];

        // Jika ada unggahan gambar baru
        if ($request->hasFile('gambar')) {
            $oldImage = $dokumentasi->gambar;

            // Simpan gambar baru
            $newPath = $request->file('gambar')->store('dokumentasi', 'public');
            $dokumentasi->gambar = $newPath;

            // Kelola file lama dengan aman: jangan hapus bila masih digunakan dokumentasi lain
            $this->safeDeleteFile($oldImage, $dokumentasi->id_dokumentasi);
        }

        $dokumentasi->save();

        return redirect()->route('admin.dokumentasi.show', $dokumentasi->id_dokumentasi)
            ->with('success', 'Data dokumentasi sekolah berhasil diperbarui.');
    }

    /**
     * Hapus dokumentasi sekolah dengan pengelolaan berkas yang aman.
     */
    public function destroy(Dokumentasi $dokumentasi)
    {
        $this->authorizeAdmin();

        $filePath = $dokumentasi->gambar;
        $idDokumentasi = $dokumentasi->id_dokumentasi;

        // Hapus record database terlebih dahulu
        $dokumentasi->delete();

        // Kelola file terkait secara aman: jangan hapus file jika masih digunakan dokumentasi lain
        $this->safeDeleteFile($filePath, $idDokumentasi);

        return redirect()->route('admin.dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil dihapus secara aman dari sistem.');
    }

    /**
     * Ubah status publikasi dokumentasi secara cepat (toggle draft / published).
     */
    public function toggleStatus(Dokumentasi $dokumentasi)
    {
        $this->authorizeAdmin();

        $newStatus = ($dokumentasi->status === 'published') ? 'draft' : 'published';
        $dokumentasi->status = $newStatus;
        $dokumentasi->save();

        $label = ($newStatus === 'published') ? 'Dipublikasikan' : 'Diubah menjadi Draft';

        return back()->with('success', "Status dokumentasi berhasil {$label}.");
    }
}
