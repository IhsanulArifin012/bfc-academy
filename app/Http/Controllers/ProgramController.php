<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Coach;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::with('coach');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_program', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('jadwal', 'like', "%{$search}%")
                  ->orWhereHas('coach', function ($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->has('status') && $request->status !== null) {
            $query->where('status', $request->status);
        }

        $programs = $query->latest()->paginate(10)->withQueryString();

        return view('programs.index', compact('programs'));
    }

    public function create()
    {
        $coaches = Coach::where('status', 'aktif')->get();

        return view('programs.create', compact('coaches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jadwal' => 'required|string',
            'biaya' => 'required|numeric|min:0',
            'coach_id' => 'nullable|exists:coaches,id',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Program::create($validated);

        return redirect()->route('programs.index')
            ->with('success', 'Program latihan berhasil ditambahkan.');
    }

    public function show(Program $program)
    {
        $program->load(['coach', 'payments.player']);

        return view('programs.show', compact('program'));
    }

    public function edit(Program $program)
    {
        $coaches = Coach::where('status', 'aktif')->get();

        return view('programs.edit', compact('program', 'coaches'));
    }

    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jadwal' => 'required|string',
            'biaya' => 'required|numeric|min:0',
            'coach_id' => 'nullable|exists:coaches,id',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $program->update($validated);

        return redirect()->route('programs.index')
            ->with('success', 'Program latihan berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        $program->delete();

        return redirect()->route('programs.index')
            ->with('success', 'Program latihan berhasil dihapus.');
    }
}
