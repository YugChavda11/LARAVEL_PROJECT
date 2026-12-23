@extends('layouts.app')
@section('title', 'Maintenance History Report')
@section('page-title', 'Maintenance History Report')
@section('breadcrumb')
    <a href="{{ route('reports.index') }}">Reports</a>
    <span class="sep">›</span><span class="current">Maintenance History</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🔧 Maintenance History Report</h1>
        <p class="page-subtitle">YR Network Control Center Pvt.Ltd — {{ now()->format('d M Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('reports.maintenance.export', request()->query()) }}" class="btn btn-teal">📥 Export CSV</a>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">← Reports</a>
    </div>
</div>

<form method="GET" action="{{ route('reports.maintenance') }}">
    <div class="filter-bar">
        <div class="filter-group">
            <label>Device</label>
            <select name="network_device_id" class="form-control">
                <option value="">All Devices</option>
                @foreach($devices as $d)
                    <option value="{{ $d->id }}" {{ request('network_device_id')==$d->id?'selected':'' }}>{{ $d->device_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">All</option>
                @foreach(['Pending','In Progress','Completed'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Date From</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="filter-group">
            <label>Date To</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">🔍 Filter</button>
            <a href="{{ route('reports.maintenance') }}" class="btn btn-secondary">✕ Clear</a>
        </div>
    </div>
</form>

@if($totalCost > 0)
    <div class="alert alert-info" style="margin-bottom:20px;">
        <span class="alert-icon">💰</span>
        <strong>Total cost for current filter:</strong> ₹{{ number_format($totalCost, 2) }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <span class="card-title">{{ $records->total() }} record(s)</span>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Device</th>
                    <th>Date</th>
                    <th>Issue</th>
                    <th>Technician</th>
                    <th>Cost (₹)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                    <tr>
                        <td style="color:var(--text-muted);font-size:.8rem;">{{ $r->id }}</td>
                        <td>
                            <a href="{{ route('network-devices.show', $r->networkDevice) }}"
                               style="color:var(--navy-700);font-weight:600;">{{ $r->networkDevice?->device_name ?? 'Unknown' }}</a>
                        </td>
                        <td style="font-size:.82rem;white-space:nowrap;">{{ $r->maintenance_date->format('d M Y') }}</td>
                        <td style="max-width:220px;font-size:.85rem;">{{ Str::limit($r->issue_description, 60) }}</td>
                        <td>{{ $r->technician_name }}</td>
                        <td style="font-weight:600;">{{ number_format($r->repair_cost,2) }}</td>
                        <td>
                            @php $cls = match($r->status){'Completed'=>'badge-completed','In Progress'=>'badge-inprogress',default=>'badge-pending'}; @endphp
                            <span class="badge {{ $cls }}">{{ $r->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><div class="empty-icon">🔧</div><div class="empty-title">No records found</div></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">{{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}</span>
            {{ $records->links('pagination::simple-bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
