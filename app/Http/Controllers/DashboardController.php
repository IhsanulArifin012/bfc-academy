<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Coach;
use App\Models\Program;
use App\Models\Payment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_players' => Player::count(),
            'total_coaches' => Coach::count(),
            'active_programs' => Program::where('status', 'aktif')->count(),
            'monthly_revenue' => Payment::where('status', 'lunas')
                ->whereMonth('tanggal_bayar', Carbon::now()->month)
                ->whereYear('tanggal_bayar', Carbon::now()->year)
                ->sum('jumlah'),
        ];

        return view('dashboard', $data);
    }
}
