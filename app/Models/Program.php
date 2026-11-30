<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_program',
        'deskripsi',
        'jadwal',
        'biaya',
        'coach_id',
        'status',
    ];

    protected $casts = [
        'biaya' => 'decimal:2',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
