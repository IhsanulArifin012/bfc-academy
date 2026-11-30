<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_telepon',
        'alamat',
        'foto',
        'tanggal_bergabung',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_bergabung' => 'date',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function programs()
    {
        return $this->belongsToMany(Program::class, 'payments')
                    ->withPivot('jumlah', 'tanggal_bayar', 'metode_pembayaran', 'status', 'keterangan')
                    ->withTimestamps();
    }
}
