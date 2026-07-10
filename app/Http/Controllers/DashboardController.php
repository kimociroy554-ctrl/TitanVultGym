<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Trainer;
use App\Models\Package;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Buat flag penanda status admin
        $isAdmin = ($user->role === 'admin');

        // 1. DATA UNTUK ADMIN
        $totalTrainers   = Trainer::count();
        $totalMembers    = User::where('role', 'member')->count();
        $totalPackages   = Package::count();
        $totalActiveSubs = Subscription::where('status', 'active')->count();

        // 2. DATA UNTUK MEMBER
        $mySubscription  = Subscription::where('user_id', $user->id)
                            ->where('status', 'active')
                            ->first();

        // 3. KIRIM SEMUA VARIABEL SEKALIGUS
        // Dengan cara ini, baik Admin maupun Member tidak akan pernah kena error "Undefined variable" lagi.
        return view('dashboard', [
            'isAdmin'         => $isAdmin,
            'totalTrainers'   => $totalTrainers,
            'totalMembers'    => $totalMembers,
            'totalPackages'   => $totalPackages,
            'totalActiveSubs' => $totalActiveSubs,
            'mySubscription'  => $mySubscription
        ]);
    }
}