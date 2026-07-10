<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Package; // Mengimpor model paket jika diperlukan untuk dropdown dinamis

class MemberController extends Controller
{
    /**
     * Menampilkan daftar semua member gym
     */
    public function index()
    {
        // Mengambil seluruh user yang memiliki role sebagai member
        $members = User::where('role', 'member')->get();
        return view('members.index', compact('members'));
    }

    /**
     * Menampilkan form tambah member baru
     */
    public function create()
    {
        // Mengambil data paket langsung dari database untuk dilempar ke view jika dipakai
        $packages = Package::all();
        return view('members.create', compact('packages'));
    }

    /**
     * Menyimpan data member baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'no_hp'          => 'required|string|max:15',
            'jenis_paket'    => 'required|string',
            'tanggal_gabung' => 'required|date',
        ]);

        // Menggunakan save() manual agar created_at bisa dipaksa diisi sesuai pilihan input tanggal
        $member = new User();
        $member->name = $request->name;
        // Email otomatis dibuat dari nama member untuk mempermudah sistem login bawaan Laravel
        $member->email = strtolower(str_replace(' ', '', $request->name)) . '@titanvault.com';
        $member->password = bcrypt('password123'); // Password default member baru
        $member->role = 'member';
        $member->no_hp = $request->no_hp;
        $member->jenis_paket = $request->jenis_paket;
        $member->created_at = $request->tanggal_gabung; // 🔥 Mengunci tanggal pilihan kasir ke created_at
        $member->save();

        return redirect()->route('members.index')->with('success', 'Member baru berhasil ditambahkan otomatis ke sistem! 🎉💪');
    }

    /**
     * Menampilkan halaman edit data member
     */
    public function edit($id)
    {
        $member = User::findOrFail($id);
        $packages = Package::all();
        return view('members.edit', compact('member', 'packages'));
    }

    /**
     * Memperbarui data member di database
     */
    public function update(Request $request, $id)
    {
        $member = User::findOrFail($id);

        // 1. Proses Validasi inputan dari form edit
        $request->validate([
            'name'           => 'required|string|max:255',
            'no_hp'          => 'required|string|max:15',
            'jenis_paket'    => 'required|string',
            'tanggal_gabung' => 'required|date', 
        ]);

        // 2. Bypass penguncian timestamp laravel menggunakan save() manual
        $member->name = $request->name;
        $member->no_hp = $request->no_hp;
        $member->jenis_paket = $request->jenis_paket;
        $member->created_at = $request->tanggal_gabung; // 🔥 Memaksa perubahan tanggal gabung masuk ke database
        $member->save();

        return redirect()->route('members.index')->with('success', 'Biodata member berhasil diperbarui! 👍');
    }

    /**
     * Menghapus data member dari database
     */
    public function destroy($id)
    {
        $member = User::findOrFail($id);
        $member->delete();

        return redirect()->route('members.index')->with('success', 'Data akun member berhasil dihapus permanen! 🗑️');
    }
}