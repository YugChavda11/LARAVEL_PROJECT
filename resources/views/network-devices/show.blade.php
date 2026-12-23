@extends('layouts.app')
@section('title', $device->device_name)
@section('page-title', $device->device_name)
@section('breadcrumb')
    <a href="{{ route('network-devices.index') }}">Devices</a>
    <span class="sep">›</span><span class="current">{{ $device->device_name }}</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🖥️ {{ $device->device_name }}</h1>
        <p class="page-subtitle">
            @php
                $cls = match($device->status){'Active'=>'badge-active','Inactive'=>'badge-inactive',default=>'badge-maintenance'};
            @endphp
            <span class="badge {{ $cls }}">{{ $device->status }}</span>
            &nbsp;{{ $device->category?->icon }} {{ $device->category?->name ?? 'Uncategorized' }}
        </p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('maintenance.create', ['device_id' => $device->id]) }}" class="btn btn-warning">🔧 Record Maintenance</a>
        <a href="{{ route('network-devices.edit', $device) }}" class="btn btn-primary">✏️ Edit</a>
        <button type="button" class="btn btn-danger"
            onclick="confirmDelete('{{ route('network-devices.destroy', $device) }}',
                'Delete \'{{ addslashes($device->device_name) }}\'? Image and all maintenance records will be removed.')">
            🗑️ Delete
        </button>
        <a href="{{ route('network-devices.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-grid">

    {{-- Left column --}}
    <div>

        {{-- Device Details --}}
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><span class="card-title">📋 Device Details</span></div>
            <div class="card-body">
                <div class="detail-section-title">Identification</div>
                <div class="detail-row"><span class="detail-label">Device Name</span><span class="detail-value">{{ $device->device_name }}</span></div>
                <div class="detail-row"><span class="detail-label">IP Address</span><span class="detail-value" style="font-family:monospace;">{{ $device->ip_address }}</span></div>
                <div class="detail-row"><span class="detail-label">Serial Number</span><span class="detail-value">{{ $device->serial_number ?? '—' }}</span></div>
                <div class="detail-row"><span class="detail-label">Status</span>
                    <span class="detail-value"><span class="badge {{ $cls }}">{{ $device->status }}</span></span>
                </div>

                <div class="detail-section-title" style="margin-top:16px;">Classification</div>
                <div class="detail-row"><span class="detail-label">Category</span><span class="detail-value">{{ $device->category?->icon }} {{ $device->category?->name ?? '—' }}</span></div>
                <div class="detail-row"><span class="detail-label">Location</span><span class="detail-value">{{ $device->location ?? '—' }}</span></div>

                <div class="detail-section-title" style="margin-top:16px;">Hardware</div>
                <div class="detail-row"><span class="detail-label">Manufacturer</span><span class="detail-value">{{ $device->manufacturer ?? '—' }}</span></div>
                <div class="detail-row"><span class="detail-label">Model Number</span><span class="detail-value">{{ $device->model_number ?? '—' }}</span></div>

                <div class="detail-section-title" style="margin-top:16px;">Lifecycle</div>
                <div class="detail-row"><span class="detail-label">Purchase Date</span>
                    <span class="detail-value">{{ $device->purchase_date?->format('d M Y') ?? '—' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Warranty Expiry</span>
                    <span class="detail-value">
                        @if($device->warranty_expiry_date)
                            {{ $device->warranty_expiry_date->format('d M Y') }}
                            @if($device->warranty_expiry_date->isPast())
                                <span class="badge badge-inactive">Expired</span>
                            @else
                                <span class="badge badge-active">Active</span>
                            @endif
                        @else
                            —
                        @endif
                    </span>
                </div>

                @if($device->description)
                    <div class="detail-section-title" style="margin-top:16px;">Notes</div>
                    <div style="font-size:.875rem;color:var(--text-main);padding:8px 0;white-space:pre-line;">{{ $device->description }}</div>
                @endif

                <div class="detail-section-title" style="margin-top:16px;">System</div>
                <div class="detail-row"><span class="detail-label">Created</span><span class="detail-value" style="font-size:.82rem;">{{ $device->created_at->format('d M Y, h:i A') }}</span></div>
                <div class="detail-row"><span class="detail-label">Last Updated</span><span class="detail-value" style="font-size:.82rem;">{{ $device->updated_at->format('d M Y, h:i A') }}</span></div>

                <div class="detail-row">
                    <span class="detail-label">Total Maint. Cost</span>
                    <span class="detail-value" style="font-weight:700;color:var(--navy-700);">
                        ₹{{ number_format($device->total_maintenance_cost, 2) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Maintenance History --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">🔧 Maintenance History</span>
                <a href="{{ route('maintenance.create', ['device_id' => $device->id]) }}"
                   class="btn btn-warning btn-sm">+ Add</a>
            </div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Issue</th>
                            <th>Technician</th>
                            <th>Cost</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($device->maintenanceRecords as $m)
                            <tr>
                                <td style="font-size:.82rem;white-space:nowrap;">{{ $m->maintenance_date->format('d M Y') }}</td>
                                <td style="max-width:200px;font-size:.85rem;">{{ Str::limit($m->issue_description, 60) }}</td>
                                <td style="font-size:.85rem;">{{ $m->technician_name }}</td>
                                <td style="font-size:.85rem;">₹{{ number_format($m->repair_cost, 2) }}</td>
                                <td>
                                    @php
                                        $mcls = match($m->status){'Completed'=>'badge-completed','In Progress'=>'badge-inprogress',default=>'badge-pending'};
                                    @endphp
                                    <span class="badge {{ $mcls }}">{{ $m->status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('maintenance.show', $m) }}" class="btn btn-secondary btn-sm">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state" style="padding:24px;">
                                        <div class="empty-icon">🔧</div>
                                        <div class="empty-title">No maintenance records</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Right column: image --}}
    <div>
        <div class="card">
            <div class="card-header"><span class="card-title">📷 Device Image</span></div>
            <div class="card-body" style="text-align:center;">
                @if($device->image_url)
                    <img src="{{ $device->image_url }}" alt="{{ $device->device_name }}"
                         class="device-image-lg">
                @else
                    <div style="padding:40px;color:var(--gray-400);font-size:4rem;">🖥️</div>
                    <p style="font-size:.85rem;color:var(--text-muted);">No image uploaded</p>
                    <a href="{{ route('network-devices.edit', $device) }}" class="btn btn-secondary btn-sm">Upload Image</a>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
