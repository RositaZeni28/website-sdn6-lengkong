<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Primary key tabel
     *
     * @var string
     */
    protected $primaryKey = 'id_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke data guru (jika role user adalah guru)
     */
    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_user', 'id_user');
    }

    /**
     * Relasi ke data siswa (jika role user adalah siswa)
     */
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_user', 'id_user');
    }
}
