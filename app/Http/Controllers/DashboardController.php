<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            ['label' => 'Pengguna', 'value' => User::count(), 'icon' => 'bi-people-fill', 'color' => 'bg-sp-primary'],
            ['label' => 'Unit', 'value' => Unit::count(), 'icon' => 'bi-buildings-fill', 'color' => 'bg-emerald-500'],
            ['label' => 'Audit Log', 'value' => ActivityLog::count(), 'icon' => 'bi-clock-history', 'color' => 'bg-purple-500'],
        ];

        // Chart data: pengguna baru per bulan (6 bulan terakhir)
        $chartLabels = [];
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $chartLabels[] = now()->subMonths($i)->translatedFormat('M Y');
            $chartData[] = User::whereBetween('created_at', [
                now()->subMonths($i)->startOfMonth(),
                now()->subMonths($i)->endOfMonth(),
            ])->count();
        }

        // Data untuk tabel dengan pencarian per kolom
        $tableRows = User::with('unit')->limit(50)->get()->map(fn ($u) => [
            'nama_lengkap' => $u->nama_lengkap,
            'nip' => $u->nip ?? '-',
            'username' => $u->username,
            'email' => $u->email,
            'unit' => $u->unit?->nama_unit ?? '-',
            'created_at' => $u->created_at?->format('d/m/Y') ?? '-',
        ])->toArray();

        return view('dashboard', compact('user', 'stats', 'chartLabels', 'chartData', 'tableRows'));
    }
}
