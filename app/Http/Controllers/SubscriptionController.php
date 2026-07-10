<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Trainer;
use App\Models\Subscription;
use App\Models\User; 

class SubscriptionController extends Controller
{
    public function index()
    {
        return redirect()->route('subscriptions.create');
    }

    public function create()
    {
        $packages = Package::all();
        $trainers = Trainer::all();
        $members = User::where('role', 'member')->get(); 
        
        return view('subscriptions.create', compact('packages', 'trainers', 'members'));
    }

    public function store(Request $request)
{
    // 1. Validasi yang dinamis sesuai dengan role yang sedang login
    if (auth()->user()->role === 'admin') {
        $request->validate([
            'user_id'    => 'required|exists:users,id', // Admin wajib memilih member yang valid di DB
            'package_id' => 'required',
            'trainer_id' => 'nullable',
            'no_hp'      => 'required|string|min:10',
        ]);
        $userId = $request->user_id; // Jika admin, gunakan ID member yang dipilih dari dropdown
    } else {
        $request->validate([
            'package_id' => 'required',
            'trainer_id' => 'nullable',
            'no_hp'      => 'required|string|min:10',
        ]);
        $userId = auth()->id(); // Jika member biasa, pakai ID dia sendiri yang sedang login
    }

    // 2. Simpan transaksi pendaftaran paket ke tabel subscriptions
    $subscription = \App\Models\Subscription::create([
        'user_id'    => $userId,
        'package_id' => $request->package_id,
        'trainer_id' => ($request->trainer_id === 'Latihan Mandiri' || !$request->trainer_id) ? null : $request->trainer_id,
        'start_date' => now(),
        'end_date'   => now()->addMonth(),
        'status'     => auth()->user()->role === 'admin' ? 'active' : 'pending', // Admin langsung aktif, Member nunggu bayar
    ]);

    // 3. Update Nomor HP dan Jenis Paket langsung ke data akun Member di tabel Users
    $package = \App\Models\Package::find($request->package_id);
    $user = \App\Models\User::find($userId);
    
    if ($user) {
        $user->update([
            'jenis_paket' => $package->name,
            'no_hp'       => $request->no_hp,
        ]);
    }

    // 4. Kunci Pengalihan Halaman (Redirect)
    if (auth()->user()->role === 'admin') {
        // Admin langsung kembali ke dashboard utama dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Aktivasi Paket Gym Berhasil Diproses oleh Admin! 💪');
    }

    // Member biasa langsung DIALIKHAN otomatis ke halaman payment bawaanmu!
    return redirect()->route('subscriptions.payment', $subscription->id);
}

    public function payment($id)
    {
        $subscription = Subscription::findOrFail($id);
        
        if ($subscription->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak masbro!');
        }

        $package = Package::find($subscription->package_id);
        $trainer = Trainer::find($subscription->trainer_id);

        return view('subscriptions.payment', compact('subscription', 'package', 'trainer'));
    }

    public function pay(Request $request, $id)
    {
        $subscription = Subscription::findOrFail($id);
        
        if ($subscription->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak masbro!');
        }

        // 1. Update status transaksi di tabel subscriptions jadi active
        $subscription->update([
            'status' => 'active'
        ]);

        // 2. Ambil data paket asli untuk dioper ke tabel users
        $package = Package::find($subscription->package_id);
        $user = User::find($subscription->user_id);
        
        // Cukup update jenis_paket saja masbro, karena no_hp tidak ada di form aktivasi ini
        $user->update([
            'jenis_paket' => $package->name,
        ]);

        return redirect()->route('dashboard')->with('success', 'Pembayaran Berhasil! Keanggotaan Kamu Sudah AKTIF! 🚀🔥');
    }
}