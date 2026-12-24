<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\PenugasanGuru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengakses controller ini.
     */
    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'admin') {
            abort(403, 'Akses Ditolak: Hanya Administrator yang berwenang mengelola data akun pengguna.');
        }
    }

    /**
     * Menampilkan daftar seluruh akun pengguna dengan filter & pencarian.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = User::with(['guru.penugasan.kelas', 'siswa.kelas'])->latest('created_at');

        // Pencarian nama atau username
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('username', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter berdasarkan kelas (khusus siswa / guru)
        if ($request->filled('kelas')) {
            $kelasId = $request->kelas;
            $query->where(function ($q) use ($kelasId) {
                $q->whereHas('siswa', function ($sq) use ($kelasId) {
                    $sq->where('id_kelas', $kelasId);
                })->orWhereHas('guru.penugasan', function ($gq) use ($kelasId) {
                    $gq->where('id_kelas', $kelasId);
                });
            });
        }

        $users = $query->paginate(12)->withQueryString();
        $kelasList = Kelas::orderBy('tingkat')->get();

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'guru' => User::where('role', 'guru')->count(),
            'kepala_sekolah' => User::where('role', 'kepala_sekolah')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];

        return view('admin.users.index', compact('users', 'kelasList', 'stats'));
    }

    /**
     * Menampilkan formulir penambahan akun baru.
     */
    public function create()
    {
        $this->authorizeAdmin();

        $kelasList = Kelas::orderBy('tingkat')->get();

        return view('admin.users.create', compact('kelasList'));
    }

    /**
     * Menyimpan akun baru ke database dengan validasi ketat, konfirmasi password & database transaction.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'string', Rule::in(['admin', 'guru', 'kepala_sekolah', 'siswa'])],
            // Data profil guru
            'nip' => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'id_kelas_guru' => ['nullable', 'exists:kelas,id_kelas'],
            'mata_pelajaran' => ['nullable', 'string', 'max:100'],
            // Data profil siswa (tanpa jenis_kelamin sesuai struktur sistem)
            'id_kelas_siswa' => ['nullable', 'exists:kelas,id_kelas'],
            'nisn' => ['nullable', 'string', 'max:20', 'unique:siswa,nisn'],
            'nis' => ['nullable', 'string', 'max:20'],
            'tanggal_lahir' => ['nullable', 'date'],
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'no_telepon_wali' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama lengkap pengguna wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain. Gunakan username unik.',
            'username.alpha_dash' => 'Username hanya boleh berupa huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'username.min' => 'Username minimal harus 3 karakter.',
            'username.max' => 'Username maksimal 50 karakter.',
            'password.required' => 'Password wajib diisi untuk akun baru.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password yang dimasukkan.',
            'role.required' => 'Pilih peran (role) akun.',
            'role.in' => 'Peran akun tidak valid.',
            'id_kelas_guru.exists' => 'Kelas yang dipilih untuk guru tidak valid.',
            'id_kelas_siswa.exists' => 'Kelas yang dipilih untuk siswa tidak valid.',
            'nisn.unique' => 'NISN sudah terdaftar pada siswa lain.',
        ]);

        DB::beginTransaction();

        try {
            // 1. Simpan User Utama dengan Bcrypt Hashing
            $newUser = User::create([
                'nama' => $validated['nama'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            // 2. Simpan Data Profil Sesuai Role
            if ($validated['role'] === 'guru') {
                $guru = Guru::create([
                    'id_user' => $newUser->id_user,
                    'nama_guru' => $newUser->nama,
                    'nip' => $validated['nip'] ?? null,
                    'jabatan' => $validated['jabatan'] ?? 'Guru Kelas',
                    'foto' => null,
                ]);

                if (! empty($validated['id_kelas_guru'])) {
                    PenugasanGuru::create([
                        'id_guru' => $guru->id_guru,
                        'id_kelas' => $validated['id_kelas_guru'],
                        'peran' => $validated['jabatan'] ?? 'Guru Kelas',
                        'mata_pelajaran' => $validated['mata_pelajaran'] ?? null,
                        'tahun_ajaran' => '2026/2027',
                    ]);
                }
            } elseif ($validated['role'] === 'siswa') {
                Siswa::create([
                    'id_user' => $newUser->id_user,
                    'id_kelas' => $validated['id_kelas_siswa'] ?? null,
                    'nisn' => $validated['nisn'] ?? null,
                    'nis' => $validated['nis'] ?? null,
                    'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'nama_wali' => $validated['nama_wali'] ?? null,
                    'no_telepon_wali' => $validated['no_telepon_wali'] ?? null,
                ]);
            }
            // Role 'admin' dan 'kepala_sekolah' hanya memerlukan akun pada tabel users

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'Akun '.str_replace('_', ' ', $newUser->role).' "'.$newUser->nama.'" ('.$newUser->username.') berhasil dibuat dan disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan akun baru: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->except(['password', 'password_confirmation']),
            ]);

            return back()->withInput()->with('error', 'Terjadi kegagalan saat menyimpan akun baru: '.$e->getMessage());
        }
    }

    /**
     * Menampilkan formulir edit akun.
     */
    public function edit(User $user)
    {
        $this->authorizeAdmin();

        $user->load(['guru.penugasan', 'siswa']);
        $kelasList = Kelas::orderBy('tingkat')->get();

        return view('admin.users.edit', compact('user', 'kelasList'));
    }

    /**
     * Memperbarui akun pengguna dengan validasi dan penanganan password opsional.
     */
    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id_user, 'id_user')],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'string', Rule::in(['admin', 'guru', 'kepala_sekolah', 'siswa'])],
            // Data opsional guru
            'nip' => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'id_kelas_guru' => ['nullable', 'exists:kelas,id_kelas'],
            'mata_pelajaran' => ['nullable', 'string', 'max:100'],
            // Data opsional siswa (tanpa jenis kelamin)
            'id_kelas_siswa' => ['nullable', 'exists:kelas,id_kelas'],
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('siswa', 'nisn')->ignore($user->siswa?->id_siswa, 'id_siswa')],
            'nis' => ['nullable', 'string', 'max:20'],
            'tanggal_lahir' => ['nullable', 'date'],
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'no_telepon_wali' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama lengkap pengguna wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain. Gunakan username unik.',
            'password.min' => 'Password minimal harus 6 karakter jika ingin diubah.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'id_kelas_guru.exists' => 'Kelas guru yang dipilih tidak valid.',
            'id_kelas_siswa.exists' => 'Kelas siswa yang dipilih tidak valid.',
        ]);

        // Pencegahan: Jangan ubah role admin terakhir menjadi role lain
        if ($user->role === 'admin' && $validated['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withInput()->with('error', 'Tidak dapat mengubah peran Administrator terakhir. Sistem harus memiliki minimal satu akun Admin.');
        }

        DB::beginTransaction();

        try {
            $user->nama = $validated['nama'];
            $user->username = $validated['username'];
            $user->role = $validated['role'];

            // Jika password diisi, hash password baru. Jika kosong, pertahankan password lama!
            if (! empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            // Tangani pembaruan profil sesuai role
            if ($user->role === 'guru') {
                $guru = Guru::updateOrCreate(
                    ['id_user' => $user->id_user],
                    [
                        'nama_guru' => $user->nama,
                        'nip' => $validated['nip'] ?? null,
                        'jabatan' => $validated['jabatan'] ?? 'Guru Kelas',
                    ]
                );

                if (! empty($validated['id_kelas_guru'])) {
                    PenugasanGuru::updateOrCreate(
                        [
                            'id_guru' => $guru->id_guru,
                            'id_kelas' => $validated['id_kelas_guru'],
                        ],
                        [
                            'peran' => $validated['jabatan'] ?? 'Guru Kelas',
                            'mata_pelajaran' => $validated['mata_pelajaran'] ?? null,
                            'tahun_ajaran' => '2026/2027',
                        ]
                    );
                }
            } elseif ($user->role === 'siswa') {
                Siswa::updateOrCreate(
                    ['id_user' => $user->id_user],
                    [
                        'id_kelas' => $validated['id_kelas_siswa'] ?? null,
                        'nisn' => $validated['nisn'] ?? null,
                        'nis' => $validated['nis'] ?? null,
                        'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                        'alamat' => $validated['alamat'] ?? null,
                        'nama_wali' => $validated['nama_wali'] ?? null,
                        'no_telepon_wali' => $validated['no_telepon_wali'] ?? null,
                    ]
                );
            }

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'Data akun "'.$user->nama.'" berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Gagal memperbarui akun: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user' => $user->id_user,
            ]);

            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui akun: '.$e->getMessage());
        }
    }

    /**
     * Menghapus akun pengguna dengan pencegahan kesalahan dan perlindungan integritas data.
     */
    public function destroy(User $user)
    {
        $this->authorizeAdmin();

        // 1. Cegah Admin menghapus akunnya sendiri
        if ($user->id_user === Auth::id()) {
            return back()->with('error', 'Aksi ditolak: Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        // 2. Cegah penghapusan akun Admin terakhir
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Aksi ditolak: Tidak dapat menghapus akun Administrator terakhir dalam sistem.');
        }

        // 3. Tangani relasi data penting secara aman:
        // Pindahkan kepemilikan dokumen arsip ke Admin yang sedang aktif agar arsip sekolah tidak terhapus
        Dokumen::where('id_user', $user->id_user)->update([
            'id_user' => Auth::id(),
        ]);

        $deletedName = $user->nama;
        $deletedRole = $user->role;

        // 4. Hapus data akun pengguna (relasi profile siswa/guru akan terhapus via foreign key cascade)
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun '.str_replace('_', ' ', $deletedRole).' "'.$deletedName.'" berhasil dihapus dari sistem dengan aman.');
    }
}
