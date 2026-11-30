<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Player;
use App\Models\Program;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['player', 'program']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('player', function ($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('program', function ($q2) use ($search) {
                      $q2->where('nama_program', 'like', "%{$search}%");
                  })
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(10)->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $players = Player::where('status', 'aktif')->get();
        $programs = Program::where('status', 'aktif')->get();

        return view('payments.create', compact('players', 'programs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'player_id' => 'required|exists:players,id',
            'program_id' => 'required|exists:programs,id',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required|in:tunai,transfer',
            'status' => 'required|in:lunas,belum_lunas',
            'keterangan' => 'nullable|string',
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['player', 'program']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $players = Player::where('status', 'aktif')->get();
        $programs = Program::where('status', 'aktif')->get();

        return view('payments.edit', compact('payment', 'players', 'programs'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'player_id' => 'required|exists:players,id',
            'program_id' => 'required|exists:programs,id',
            'jumlah' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'metode_pembayaran' => 'required|in:tunai,transfer',
            'status' => 'required|in:lunas,belum_lunas',
            'keterangan' => 'nullable|string',
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
