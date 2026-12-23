<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\NetworkDevice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NetworkDeviceController extends Controller
{
    // ── List / Search / Filter ──────────────────────────────────────────────

    public function index(Request $request): View
    {
        $query = NetworkDevice::with('category')->latest();

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('device_name',   'like', "%{$search}%")
                  ->orWhere('ip_address',  'like', "%{$search}%")
                  ->orWhere('serial_number','like', "%{$search}%");
            });
        }

        // Filters
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($location = $request->input('location')) {
            $query->where('location', 'like', "%{$location}%");
        }
        if ($manufacturer = $request->input('manufacturer')) {
            $query->where('manufacturer', 'like', "%{$manufacturer}%");
        }

        $devices    = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('network-devices.index', compact('devices', 'categories'));
    }

    // ── Show single device ──────────────────────────────────────────────────

    public function show(NetworkDevice $networkDevice): View
    {
        $networkDevice->load(['category', 'maintenanceRecords' => function ($q) {
            $q->latest('maintenance_date');
        }]);

        return view('network-devices.show', ['device' => $networkDevice]);
    }

    // ── Create form ─────────────────────────────────────────────────────────

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $statuses   = NetworkDevice::statuses();

        return view('network-devices.create', compact('categories', 'statuses'));
    }

    // ── Store ───────────────────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDevice($request);

        // Handle image upload
        $validated['image_path'] = $this->handleImageUpload($request);

        NetworkDevice::create($validated);

        return redirect()
            ->route('network-devices.index')
            ->with('success', 'Network device "' . $validated['device_name'] . '" added successfully.');
    }

    // ── Edit form ───────────────────────────────────────────────────────────

    public function edit(NetworkDevice $networkDevice): View
    {
        $categories = Category::orderBy('name')->get();
        $statuses   = NetworkDevice::statuses();

        return view('network-devices.edit', [
            'device'     => $networkDevice,
            'categories' => $categories,
            'statuses'   => $statuses,
        ]);
    }

    // ── Update ──────────────────────────────────────────────────────────────

    public function update(Request $request, NetworkDevice $networkDevice): RedirectResponse
    {
        $validated = $this->validateDevice($request, $networkDevice->id);

        // Handle image interaction
        if ($request->has('remove_image') && $request->input('remove_image') == '1') {
            // User explicitly requested image removal
            $networkDevice->deleteImage();
            $validated['image_path'] = null;
        } elseif ($request->hasFile('image')) {
            // New image uploaded — delete old one, store new one
            $networkDevice->deleteImage();
            $validated['image_path'] = $this->handleImageUpload($request);
        } else {
            // No change — keep the existing image_path
            $validated['image_path'] = $networkDevice->image_path;
        }

        $networkDevice->update($validated);

        return redirect()
            ->route('network-devices.show', $networkDevice)
            ->with('success', 'Network device "' . $networkDevice->device_name . '" updated successfully.');
    }

    // ── Destroy ─────────────────────────────────────────────────────────────

    public function destroy(NetworkDevice $networkDevice): RedirectResponse
    {
        $name = $networkDevice->device_name;

        // Delete the device's own image only
        $networkDevice->deleteImage();

        $networkDevice->delete();

        return redirect()
            ->route('network-devices.index')
            ->with('success', "Network device \"{$name}\" deleted successfully.");
    }

    // ── Private helpers ─────────────────────────────────────────────────────

    private function validateDevice(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'device_name'          => 'required|string|max:100',
            'ip_address'           => [
                'required', 'ip',
                Rule::unique('network_devices', 'ip_address')->ignore($ignoreId),
            ],
            'category_id'          => 'required|exists:categories,id',
            'location'             => 'nullable|string|max:150',
            'manufacturer'         => 'nullable|string|max:100',
            'model_number'         => 'nullable|string|max:100',
            'serial_number'        => [
                'nullable', 'string', 'max:100',
                Rule::unique('network_devices', 'serial_number')->ignore($ignoreId),
            ],
            'purchase_date'        => 'nullable|date',
            'warranty_expiry_date' => 'nullable|date|after_or_equal:purchase_date',
            'status'               => ['required', Rule::in(NetworkDevice::statuses())],
            'description'          => 'nullable|string|max:1000',
            'image'                => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    /**
     * Store an uploaded image safely and return the relative path.
     * Returns null if no file was uploaded.
     */
    private function handleImageUpload(Request $request): ?string
    {
        if (!$request->hasFile('image') || !$request->file('image')->isValid()) {
            return null;
        }

        $file      = $request->file('image');
        $extension = strtolower($file->getClientOriginalExtension());

        // Double-check MIME to prevent executable disguised as image
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            return null;
        }

        // Safe unique filename
        $filename = Str::uuid() . '.' . $extension;

        $file->storeAs('network-devices', $filename, 'public');

        return 'network-devices/' . $filename;
    }
}