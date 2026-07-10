<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainer;

class TrainerController extends Controller
{
    public function index()
    {
        $trainers = Trainer::all();
        return view('trainers.index', compact('trainers'));
    }

    public function create()
    {
        return view('trainers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
        ]);

        Trainer::create([
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'specialty' => $request->specialty,
        ]);

        return redirect()->route('trainers.index')->with('success', 'Trainer baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $trainer = Trainer::findOrFail($id);
        return view('trainers.edit', compact('trainer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
        ]);

        $trainer = Trainer::findOrFail($id);
        $trainer->update([
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'specialty' => $request->specialty,
        ]);

        return redirect()->route('trainers.index')->with('success', 'Data trainer berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $trainer = Trainer::findOrFail($id);
        $trainer->delete();

        return redirect()->route('trainers.index')->with('success', 'Trainer berhasil dihapus!');
    }
}