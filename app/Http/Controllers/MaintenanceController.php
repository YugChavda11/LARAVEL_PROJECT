<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use App\Models\NetworkDevice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = MaintenanceRecord::with('networkDevice')->latest('maintenance_date');

        // Filters
        if ($deviceId = $request->input('network_device_id')) {
            $query->where('network_device_id', $deviceId);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($technician = $request->input('technician_name')) {
            $query->where('technician_name', 'like', "%{$technician}%");
        }
        if ($from = $request->input('date_from')) {
            $query->where('maintenance_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->where('maintenance_date', '<=', $to);
        }

        $records = $query->paginate(15)->withQueryString();
        $devices  = NetworkDevice::orderBy('device_name')->get();
        $statuses = MaintenanceRecord::statuses();

        return view('maintenance.index', compact('records', 'devices', 'statuses'));
    }

    public function create(Request $request): View
    {
        $devices  = NetworkDevice::orderBy('device_name')->get();
        $statuses = MaintenanceRecord::statuses();
        $selectedDevice = $request->query('device_id');

        return view('maintenance.create', compact('devices', 'statuses', 'selectedDevice'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRecord($request);

        MaintenanceRecord::create($validated);

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Maintenance record created successfully.');
    }

    public function show(MaintenanceRecord $maintenance): View
    {
        $maintenance->load('networkDevice');

        return view('maintenance.show', compact('maintenance'));
    }

    public function edit(MaintenanceRecord $maintenance): View
    {
        $devices  = NetworkDevice::orderBy('device_name')->get();
        $statuses = MaintenanceRecord::statuses();

        return view('maintenance.edit', compact('maintenance', 'devices', 'statuses'));
    }

    public function update(Request $request, MaintenanceRecord $maintenance): RedirectResponse
    {
        $validated = $this->validateRecord($request);

        $maintenance->update($validated);

        return redirect()
            ->route('maintenance.show', $maintenance)
            ->with('success', 'Maintenance record updated successfully.');
    }

    public function destroy(MaintenanceRecord $maintenance): RedirectResponse
    {
        $maintenance->delete();

        return redirect()
            ->route('maintenance.index')
            ->with('success', 'Maintenance record deleted successfully.');
    }

    private function validateRecord(Request $request): array
    {
        return $request->validate([
            'network_device_id'  => 'required|exists:network_devices,id',
            'maintenance_date'   => 'required|date',
            'issue_description'  => 'required|string|max:1000',
            'action_taken'       => 'nullable|string|max:1000',
            'technician_name'    => 'required|string|max:100',
            'repair_cost'        => 'required|numeric|min:0|max:9999999.99',
            'status'             => ['required', Rule::in(MaintenanceRecord::statuses())],
            'notes'              => 'nullable|string|max:1000',
        ]);
    }
}
