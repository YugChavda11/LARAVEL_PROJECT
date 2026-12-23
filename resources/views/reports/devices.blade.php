@extends('layouts.app')
@section('title', 'Device Inventory Report')
@section('page-title', 'Device Inventory Report')
@section('breadcrumb')
    <a href="{{ route('reports.index') }}">Reports</a>
    <span class="sep">›</span><span class="current">Device Inventory</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🖥️ Device Inventory Report</h1>
        <p class="page-subtitle">YR Network Control Center Pvt.Ltd — {{ now()->format('d M Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('reports.devices.export', request()->query()) }}" class="btn btn-teal">📥 Export CSV</a>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">← Reports</a>
    </div>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('reports.devices') }}">
    <div class="filter-bar">
        <div class="filter-group">
            <label>Category</label>
            <select name="category_id" class="form-control">
                <option value="">All Categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">All</option>
                @foreach(['Active','Inactive','Maintenance'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Purchase Date From</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="filter-group">
            <label>Purchase Date To</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">🔍 Filter</button>
            <a href="{{ route('reports.devices') }}" class="btn btn-secondary">✕ Clear</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-header">
        <span class="card-title">{{ $devices->total() }} device(s)</span>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Device Name</th>
                    <th>IP Address</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Manufacturer</th>
                    <th>Model</th>
                    <th>Purchase Date</th>
                    <th>Warranty</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devices as $d)
                    <tr>
                        <td style="color:var(--text-muted);font-size:.8rem;">{{ $d->id }}</td>
                        <td>
                            <a href="{{ route('network-devices.show', $d) }}"
                               style="color:var(--navy-700);font-weight:600;">{{ $d->device_name }}</a>
                        </td>
                        <td style="font-family:monospace;font-size:.82rem;">{{ $d->ip_address }}</td>
                        <td>{{ $d->category?->name ?? '—' }}</td>
                        <td>{{ $d->location ?? '—' }}</td>
                        <td>{{ $d->manufacturer ?? '—' }}</td>
                        <td>{{ $d->model_number ?? '—' }}</td>
                        <td style="font-size:.82rem;">{{ $d->purchase_date?->format('d M Y') ?? '—' }}</td>
                        <td style="font-size:.82rem;">
                            @if($d->warranty_expiry_date)
                                {{ $d->warranty_expiry_date->format('d M Y') }}
                                @if($d->warranty_expiry_date->isPast())
                                    <span class="badge badge-inactive" style="font-size:.65rem;">Exp</span>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $d->status==='Active'?'badge-active':($d->status==='Inactive'?'badge-inactive':'badge-maintenance') }}">
                                {{ $d->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">
                            <div class="empty-state"><div class="empty-icon">🖥️</div><div class="empty-title">No devices match filters</div></div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($devices->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">{{ $devices->firstItem() }}–{{ $devices->lastItem() }} of {{ $devices->total() }}</span>
            {{ $devices->links('pagination::simple-bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
