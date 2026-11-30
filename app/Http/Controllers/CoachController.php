<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoachController extends Controller
{
    public function index(Request $request)
    {
        $query = Coach::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('spesialisasi', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }

        $coaches = $query->latest()->paginate(10)->withQueryString();

        return view('coaches.index', compact('coaches'));
    }

    public function create()
    {
        return view('coaches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'spesialisasi' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('coaches', 'public');
        }

        Coach::create($validated);

        return redirect()->route('coaches.index')
            ->with('success', 'Data pelatih berhasil ditambahkan.');
    }

    public function show(Coach $coach)
    {
        $coach->load('programs');

        return view('coaches.show', compact('coach'));
    }

    public function edit(Coach $coach)
    {
        return view('coaches.edit', compact('coach'));
    }

    public function update(Request $request, Coach $coach)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'spesialisasi' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if ($request->hasFile('foto')) {
            if ($coach->foto) {
                Storage::disk('public')->delete($coach->foto);
            }
            $validated['foto'] = $request->file('foto')->store('coaches', 'public');
        }

        $coach->update($validated);

        return redirect()->route('coaches.index')
            ->with('success', 'Data pelatih berhasil diperbarui.');
    }

    public function destroy(Coach $coach)
    {
        if ($coach->foto) {
            Storage::disk('public')->delete($coach->foto);
        }

        $coach->delete();

        return redirect()->route('coaches.index')
            ->with('success', 'Data pelatih berhasil dihapus.');
    }
}
