<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MaintenanceRecord;
use App\Models\NetworkDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ── Summary counts ──────────────────────────────────────────────────
        $totalDevices      = NetworkDevice::count();
        $activeDevices     = NetworkDevice::where('status', 'Active')->count();
        $inactiveDevices   = NetworkDevice::where('status', 'Inactive')->count();
        $maintenanceDevices= NetworkDevice::where('status', 'Maintenance')->count();
        $totalCategories   = Category::count();
        $pendingMaint      = MaintenanceRecord::where('status', 'Pending')->count();

        // ── Recent devices (last 8) ─────────────────────────────────────────
        $recentDevices = NetworkDevice::with('category')
            ->latest()
            ->take(8)
            ->get();

        // ── Recent maintenance (last 6) ─────────────────────────────────────
        $recentMaintenance = MaintenanceRecord::with('networkDevice')
            ->latest()
            ->take(6)
            ->get();

        // ── Chart data ──────────────────────────────────────────────────────

        // 1) Device status distribution
        $statusCounts = NetworkDevice::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // 2) Devices by category
        $devicesByCategory = Category::withCount('networkDevices')
            ->orderByDesc('network_devices_count')
            ->get()
            ->map(fn($c) => ['name' => $c->name, 'count' => $c->network_devices_count]);

        // 3) Monthly maintenance (last 12 months)
        $monthlyMaintenance = MaintenanceRecord::select(
                DB::raw("DATE_FORMAT(maintenance_date, '%Y-%m') as month"),
                DB::raw('count(*) as count'),
                DB::raw('SUM(repair_cost) as total_cost')
            )
            ->where('maintenance_date', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // Build 12-month labels + data arrays
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $months->put($key, [
                'label' => now()->subMonths($i)->format('M Y'),
                'count' => $monthlyMaintenance->get($key)?->count ?? 0,
                'cost'  => (float)($monthlyMaintenance->get($key)?->total_cost ?? 0),
            ]);
        }

        return view('dashboard.index', compact(
            'totalDevices', 'activeDevices', 'inactiveDevices',
            'maintenanceDevices', 'totalCategories', 'pendingMaint',
            'recentDevices', 'recentMaintenance',
            'statusCounts', 'devicesByCategory', 'months'
        ));
    }
}
