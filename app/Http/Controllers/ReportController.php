<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MaintenanceRecord;
use App\Models\NetworkDevice;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $summary = [
            'total_devices'     => NetworkDevice::count(),
            'active_devices'    => NetworkDevice::where('status', 'Active')->count(),
            'inactive_devices'  => NetworkDevice::where('status', 'Inactive')->count(),
            'maintenance_devices'=> NetworkDevice::where('status', 'Maintenance')->count(),
            'total_categories'  => Category::count(),
            'total_maint'       => MaintenanceRecord::count(),
            'total_cost'        => (float) MaintenanceRecord::sum('repair_cost'),
            'pending_maint'     => MaintenanceRecord::where('status', 'Pending')->count(),
        ];

        return view('reports.index', compact('summary'));
    }

    // ── Device Reports ──────────────────────────────────────────────────────

    public function devices(Request $request): View
    {
        $query = NetworkDevice::with('category');

        if ($category = $request->input('category_id')) {
            $query->where('category_id', $category);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->where('purchase_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->where('purchase_date', '<=', $to);
        }

        $devices    = $query->orderBy('device_name')->paginate(25)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('reports.devices', compact('devices', 'categories'));
    }

    public function exportDevices(Request $request): Response
    {
        $query = NetworkDevice::with('category');

        if ($category = $request->input('category_id')) {
            $query->where('category_id', $category);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->where('purchase_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->where('purchase_date', '<=', $to);
        }

        $devices = $query->orderBy('device_name')->get();

        $rows = [];
        $rows[] = ['YR Network Control Center Pvt.Ltd — Device Inventory Report'];
        $rows[] = ['Generated: ' . now()->format('Y-m-d H:i')];
        $rows[] = [];
        $rows[] = [
            'ID', 'Device Name', 'IP Address', 'Category', 'Location',
            'Manufacturer', 'Model Number', 'Serial Number',
            'Purchase Date', 'Warranty Expiry', 'Status', 'Description',
        ];

        foreach ($devices as $d) {
            $rows[] = [
                $d->id,
                $d->device_name,
                $d->ip_address,
                $d->category?->name ?? 'Uncategorized',
                $d->location ?? '',
                $d->manufacturer ?? '',
                $d->model_number ?? '',
                $d->serial_number ?? '',
                $d->purchase_date?->format('Y-m-d') ?? '',
                $d->warranty_expiry_date?->format('Y-m-d') ?? '',
                $d->status,
                $d->description ?? '',
            ];
        }

        return $this->csvResponse($rows, 'yr-device-inventory-' . now()->format('Ymd'));
    }

    // ── Maintenance Reports ─────────────────────────────────────────────────

    public function maintenance(Request $request): View
    {
        $query = MaintenanceRecord::with('networkDevice');

        if ($deviceId = $request->input('network_device_id')) {
            $query->where('network_device_id', $deviceId);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->where('maintenance_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->where('maintenance_date', '<=', $to);
        }

        $records  = $query->latest('maintenance_date')->paginate(25)->withQueryString();
        $devices  = NetworkDevice::orderBy('device_name')->get();
        $totalCost = $query->toBase()->sum('repair_cost');  // filtered total

        return view('reports.maintenance', compact('records', 'devices', 'totalCost'));
    }

    public function exportMaintenance(Request $request): Response
    {
        $query = MaintenanceRecord::with('networkDevice');

        if ($deviceId = $request->input('network_device_id')) {
            $query->where('network_device_id', $deviceId);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->input('date_from')) {
            $query->where('maintenance_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->where('maintenance_date', '<=', $to);
        }

        $records = $query->latest('maintenance_date')->get();

        $rows = [];
        $rows[] = ['YR Network Control Center Pvt.Ltd — Maintenance History Report'];
        $rows[] = ['Generated: ' . now()->format('Y-m-d H:i')];
        $rows[] = [];
        $rows[] = [
            'ID', 'Device', 'Date', 'Issue', 'Action Taken',
            'Technician', 'Cost (₹)', 'Status', 'Notes',
        ];

        foreach ($records as $r) {
            $rows[] = [
                $r->id,
                $r->networkDevice?->device_name ?? 'Unknown',
                $r->maintenance_date->format('Y-m-d'),
                $r->issue_description,
                $r->action_taken ?? '',
                $r->technician_name,
                number_format($r->repair_cost, 2),
                $r->status,
                $r->notes ?? '',
            ];
        }

        return $this->csvResponse($rows, 'yr-maintenance-' . now()->format('Ymd'));
    }

    // ── Category Summary ────────────────────────────────────────────────────

    public function categories(): View
    {
        $categories = Category::withCount('networkDevices')
            ->with(['networkDevices' => function ($q) {
                $q->select('category_id', 'status', DB::raw('count(*) as count'))
                  ->groupBy('category_id', 'status');
            }])
            ->orderByDesc('network_devices_count')
            ->get();

        return view('reports.categories', compact('categories'));
    }

    // ── Expenses Report ─────────────────────────────────────────────────────

    public function expenses(Request $request): View
    {
        $query = MaintenanceRecord::with('networkDevice');

        if ($from = $request->input('date_from')) {
            $query->where('maintenance_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->where('maintenance_date', '<=', $to);
        }

        $byDevice = (clone $query)
            ->select('network_device_id', DB::raw('SUM(repair_cost) as total'), DB::raw('count(*) as count'))
            ->groupBy('network_device_id')
            ->with('networkDevice')
            ->orderByDesc('total')
            ->get();

        $byMonth = (clone $query)
            ->select(
                DB::raw("DATE_FORMAT(maintenance_date, '%Y-%m') as month"),
                DB::raw('SUM(repair_cost) as total'),
                DB::raw('count(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $grandTotal = $query->sum('repair_cost');

        return view('reports.expenses', compact('byDevice', 'byMonth', 'grandTotal'));
    }

    public function exportExpenses(Request $request): Response
    {
        $query = MaintenanceRecord::with('networkDevice');

        if ($from = $request->input('date_from')) {
            $query->where('maintenance_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->where('maintenance_date', '<=', $to);
        }

        $records = $query->latest('maintenance_date')->get();

        $rows = [];
        $rows[] = ['YR Network Control Center Pvt.Ltd — Maintenance Expenses Report'];
        $rows[] = ['Generated: ' . now()->format('Y-m-d H:i')];
        $rows[] = [];
        $rows[] = ['Device', 'Date', 'Technician', 'Cost (₹)', 'Status'];

        $total = 0;
        foreach ($records as $r) {
            $rows[] = [
                $r->networkDevice?->device_name ?? 'Unknown',
                $r->maintenance_date->format('Y-m-d'),
                $r->technician_name,
                number_format($r->repair_cost, 2),
                $r->status,
            ];
            $total += $r->repair_cost;
        }

        $rows[] = [];
        $rows[] = ['', '', 'TOTAL', number_format($total, 2), ''];

        return $this->csvResponse($rows, 'yr-expenses-' . now()->format('Ymd'));
    }

    // ── CSV helper ──────────────────────────────────────────────────────────

    private function csvResponse(array $rows, string $basename): Response
    {
        $output = '';
        foreach ($rows as $row) {
            $escaped = array_map(function ($cell) {
                $cell = str_replace('"', '""', (string) $cell);
                return '"' . $cell . '"';
            }, $row);
            $output .= implode(',', $escaped) . "\r\n";
        }

        return response($output, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $basename . '.csv"',
            'Cache-Control'       => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
