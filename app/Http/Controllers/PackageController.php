<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Http\Requests\StorePackageRequest;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(StorePackageRequest $request)
    {
        // Menyimpan data yang sudah lolos validasi ke database
        Package::create($request->validated());

        return redirect()->route('packages.index')->with('success', 'Paket gym berhasil ditambahkan!');
    }

    public function edit(Package $package)
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration_days' => 'required|numeric',
        ]);

        $package->update($validated);

        return redirect()->route('packages.index')->with('success', 'Paket gym berhasil diperbarui!');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('packages.index')->with('success', 'Paket gym berhasil dihapus!');
    }
}