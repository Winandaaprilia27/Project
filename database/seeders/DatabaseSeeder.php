<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PencakMember extends Model
{
    protected $table = 'pencak_members'; // Pastikan ini sesuai
    
    protected $fillable = [
        'member_code',
        'name',
        'belt_level',
        'position',
        'join_date',
        'phone',
        'address'
    ];
    
    // Relasi dengan presensi
    public function trainingAttendances()
    {
        return $this->hasMany(TrainingAttendance::class);
    }
}