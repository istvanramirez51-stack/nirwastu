<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Jemaat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $stats = [];
        if ($user->can('members.view')) {
            $stats['jemaat_aktif'] = Jemaat::where('status', 'aktif')->count();
            $stats['jemaat_total'] = Jemaat::count();
        }

        $recent = $user->can('audit.view')
            ? ActivityLog::with('user')->latest('created_at')->limit(8)->get()
            : collect();

        return view('dashboard.index', compact('stats', 'recent'));
    }
}