<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    // Nama tabel yang digunakan
    protected $table = 'attendance';

    // Primary key dari tabel
    protected $primaryKey = 'attendance_id';

    // Tidak menggunakan timestamps bawaan (created_at dan updated_at)
    public $timestamps = false;

    // Kolom-kolom yang bisa diisi secara mass assignment
    protected $fillable = [
        'event_id',
        'user_id',
        'status',
        'waktu_presensi',
    ];

    /**
     * Relasi ke model User
     */
    public function user()
    {
        return $this->belongsTo(TblUser::class, 'user_id', 'user_id');
    }

    /**
     * Relasi ke model Event
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }
}
