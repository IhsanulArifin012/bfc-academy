<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id',
        'program_id',
        'jumlah',
        'tanggal_bayar',
        'metode_pembayaran',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal_bayar' => 'date',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
