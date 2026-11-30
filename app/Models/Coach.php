<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'no_telepon',
        'email',
        'spesialisasi',
        'foto',
        'status',
    ];

    public function programs()
    {
        return $this->hasMany(Program::class);
    }
}
