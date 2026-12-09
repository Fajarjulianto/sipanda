<?php

namespace App\Http\Controllers;

use App\Enums\PeranUser;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $dasar = match ($user->peran) {
            PeranUser::Admin => Permintaan::query(),
            PeranUser::Developer => Permintaan::query()->where('developer_id', $user->id),
            PeranUser::Operator => Permintaan::query()->where('perangkat_daerah_id', $user->perangkat_daerah_id),
        };

        $ringkasan = (clone $dasar)
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $terbaru = (clone $dasar)
            ->with(['perangkatDaerah', 'pemohon', 'developer'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'total' => (clone $dasar)->count(),
            'ringkasan' => $ringkasan,
            'terbaru' => $terbaru,
            'developerAktif' => $user->peran === PeranUser::Admin
                ? User::query()->where('peran', PeranUser::Developer)->count()
                : null,
        ]);
    }
}
