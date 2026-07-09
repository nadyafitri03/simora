<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class TblUser extends Authenticatable
{
    use Notifiable;

    // Tabel yang digunakan
    protected $table = 'tbl_users';

    // Primary key dari tabel
    protected $primaryKey = 'user_id';

    // Laravel akan menggunakan created_at dan updated_at
    public $timestamps = true;

    // Kolom-kolom yang dapat diisi
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'nim',
        'created_at',
        'updated_at',
    ];

    // Kolom yang disembunyikan saat serialisasi model
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke tabel attendance
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'user_id', 'user_id');
    }
}
