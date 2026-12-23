@extends('layouts.app')
@section('title', $category->name)
@section('page-title', $category->name)
@section('breadcrumb')
    <a href="{{ route('categories.index') }}">Categories</a>
    <span class="sep">›</span><span class="current">{{ $category->name }}</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $category->icon ?? '📁' }} {{ $category->name }}</h1>
        <p class="page-subtitle">{{ $category->description ?? 'No description provided.' }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-primary">✏️ Edit</a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div class="card" style="margin-bottom:24px;">
    <div class="card-body">
        <div class="detail-row">
            <span class="detail-label">Category Name</span>
            <span class="detail-value">{{ $category->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Icon</span>
            <span class="detail-value" style="font-size:1.3rem;">{{ $category->icon ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Description</span>
            <span class="detail-value">{{ $category->description ?? '—' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Total Devices</span>
            <span class="detail-value"><strong>{{ $category->network_devices_count }}</strong></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Created At</span>
            <span class="detail-value">{{ $category->created_at->format('d M Y, h:i A') }}</span>
        </div>
    </div>
</div>

{{-- Devices in this category --}}
<div class="card">
    <div class="card-header">
        <span class="card-title">🖥️ Devices in this Category</span>
        <a href="{{ route('network-devices.create') }}" class="btn btn-teal btn-sm">+ Add Device</a>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Device Name</th>
                    <th>IP Address</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devices as $d)
                    <tr>
                        <td><a href="{{ route('network-devices.show', $d) }}" style="color:var(--navy-700);font-weight:600;">{{ $d->device_name }}</a></td>
                        <td style="font-family:monospace;">{{ $d->ip_address }}</td>
                        <td>{{ $d->location ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $d->status === 'Active' ? 'badge-active' : ($d->status === 'Inactive' ? 'badge-inactive' : 'badge-maintenance') }}">
                                {{ $d->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('network-devices.show', $d) }}" class="btn btn-secondary btn-sm">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">🖥️</div>
                                <div class="empty-title">No devices in this category</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $devices->links('pagination::simple-bootstrap-4') }}
</div>
@endsection
