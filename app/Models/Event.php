<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'event_id';
    public $timestamps = false;

    protected $fillable = [
        'event_name', 'event_date', 'start_time', 'end_time', 'organizer_name', 'description', 'created_by', 'qr_code',
    ];

    // Relasi ke attendance
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'event_id', 'event_id');
    }
}
