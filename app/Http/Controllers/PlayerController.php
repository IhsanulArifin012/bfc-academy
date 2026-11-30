<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $query = Player::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }

        $players = $query->latest()->paginate(10)->withQueryString();

        return view('players.index', compact('players'));
    }

    public function create()
    {
        return view('players.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('players', 'public');
        }

        Player::create($validated);

        return redirect()->route('players.index')
            ->with('success', 'Data pemain berhasil ditambahkan.');
    }

    public function show(Player $player)
    {
        $player->load('payments.program');

        return view('players.show', compact('player'));
    }

    public function edit(Player $player)
    {
        return view('players.edit', compact('player'));
    }

    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_bergabung' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($player->foto) {
                Storage::disk('public')->delete($player->foto);
            }
            $validated['foto'] = $request->file('foto')->store('players', 'public');
        }

        $player->update($validated);

        return redirect()->route('players.index')
            ->with('success', 'Data pemain berhasil diperbarui.');
    }

    public function destroy(Player $player)
    {
        if ($player->foto) {
            Storage::disk('public')->delete($player->foto);
        }

        $player->delete();

        return redirect()->route('players.index')
            ->with('success', 'Data pemain berhasil dihapus.');
    }
}
