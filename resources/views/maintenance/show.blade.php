@extends('layouts.app')
@section('title', 'Maintenance Record #' . $maintenance->id)
@section('page-title', 'Maintenance Detail')
@section('breadcrumb')
    <a href="{{ route('maintenance.index') }}">Maintenance</a>
    <span class="sep">›</span><span class="current">#{{ $maintenance->id }}</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🔧 Maintenance Record #{{ $maintenance->id }}</h1>
        <p class="page-subtitle">
            @php
                $cls = match($maintenance->status){'Completed'=>'badge-completed','In Progress'=>'badge-inprogress',default=>'badge-pending'};
            @endphp
            <span class="badge {{ $cls }}">{{ $maintenance->status }}</span>
        </p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('maintenance.edit', $maintenance) }}" class="btn btn-primary">✏️ Edit</a>
        <button type="button" class="btn btn-danger"
            onclick="confirmDelete('{{ route('maintenance.destroy', $maintenance) }}',
                'Delete this maintenance record? This cannot be undone.')">
            🗑️ Delete
        </button>
        <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div style="max-width:800px;">
    <div class="card">
        <div class="card-body">

            <div class="detail-section-title">Device Information</div>
            <div class="detail-row">
                <span class="detail-label">Device</span>
                <span class="detail-value">
                    <a href="{{ route('network-devices.show', $maintenance->networkDevice) }}"
                       style="color:var(--navy-700);font-weight:600;">
                        {{ $maintenance->networkDevice?->device_name ?? 'Unknown' }}
                    </a>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">IP Address</span>
                <span class="detail-value" style="font-family:monospace;">
                    {{ $maintenance->networkDevice?->ip_address ?? '—' }}
                </span>
            </div>

            <div class="detail-section-title" style="margin-top:16px;">Maintenance Details</div>
            <div class="detail-row">
                <span class="detail-label">Date</span>
                <span class="detail-value">{{ $maintenance->maintenance_date->format('d M Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value"><span class="badge {{ $cls }}">{{ $maintenance->status }}</span></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Technician</span>
                <span class="detail-value">{{ $maintenance->technician_name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Repair Cost</span>
                <span class="detail-value" style="font-weight:700;color:var(--navy-700);">
                    ₹{{ number_format($maintenance->repair_cost, 2) }}
                </span>
            </div>

            <div class="detail-section-title" style="margin-top:16px;">Issue & Resolution</div>
            <div style="margin-bottom:16px;">
                <div style="font-size:.78rem;font-weight:700;color:var(--text-muted);margin-bottom:6px;">Issue Description</div>
                <div style="background:var(--gray-50);border-radius:var(--radius-sm);padding:12px;font-size:.875rem;white-space:pre-line;">{{ $maintenance->issue_description }}</div>
            </div>

            @if($maintenance->action_taken)
                <div style="margin-bottom:16px;">
                    <div style="font-size:.78rem;font-weight:700;color:var(--text-muted);margin-bottom:6px;">Action Taken</div>
                    <div style="background:var(--teal-50);border-radius:var(--radius-sm);padding:12px;font-size:.875rem;white-space:pre-line;">{{ $maintenance->action_taken }}</div>
                </div>
            @endif

            @if($maintenance->notes)
                <div style="margin-bottom:16px;">
                    <div style="font-size:.78rem;font-weight:700;color:var(--text-muted);margin-bottom:6px;">Notes</div>
                    <div style="background:var(--gray-50);border-radius:var(--radius-sm);padding:12px;font-size:.875rem;white-space:pre-line;">{{ $maintenance->notes }}</div>
                </div>
            @endif

            <div class="detail-section-title" style="margin-top:16px;">System</div>
            <div class="detail-row">
                <span class="detail-label">Created</span>
                <span class="detail-value" style="font-size:.82rem;">{{ $maintenance->created_at->format('d M Y, h:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Last Updated</span>
                <span class="detail-value" style="font-size:.82rem;">{{ $maintenance->updated_at->format('d M Y, h:i A') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
