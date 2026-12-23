@extends('layouts.app')
@section('title', 'Maintenance Records')
@section('page-title', 'Maintenance Management')
@section('breadcrumb')<span class="current">Maintenance</span>@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🔧 Maintenance Records</h1>
        <p class="page-subtitle">Track device maintenance history and status</p>
    </div>
    <a href="{{ route('maintenance.create') }}" class="btn btn-warning">➕ Record Maintenance</a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('maintenance.index') }}">
    <div class="filter-bar">
        <div class="filter-group">
            <label>Device</label>
            <select name="network_device_id" class="form-control">
                <option value="">All Devices</option>
                @foreach($devices as $d)
                    <option value="{{ $d->id }}" {{ request('network_device_id') == $d->id ? 'selected' : '' }}>
                        {{ $d->device_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Technician</label>
            <input type="text" name="technician_name" class="form-control"
                   value="{{ request('technician_name') }}" placeholder="Filter by technician">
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
            <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">✕ Clear</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-header">
        <span class="card-title">{{ $records->total() }} record(s) found</span>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Device</th>
                    <th>Date</th>
                    <th>Issue</th>
                    <th>Technician</th>
                    <th>Cost</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $rec)
                    <tr>
                        <td>
                            <a href="{{ route('network-devices.show', $rec->networkDevice) }}"
                               style="color:var(--navy-700);font-weight:600;">
                                {{ $rec->networkDevice?->device_name ?? 'Unknown' }}
                            </a>
                        </td>
                        <td style="font-size:.82rem;white-space:nowrap;">{{ $rec->maintenance_date->format('d M Y') }}</td>
                        <td style="max-width:220px;font-size:.85rem;">{{ Str::limit($rec->issue_description, 60) }}</td>
                        <td style="font-size:.85rem;">{{ $rec->technician_name }}</td>
                        <td style="font-size:.85rem;white-space:nowrap;">₹{{ number_format($rec->repair_cost, 2) }}</td>
                        <td>
                            @php
                                $cls = match($rec->status){'Completed'=>'badge-completed','In Progress'=>'badge-inprogress',default=>'badge-pending'};
                            @endphp
                            <span class="badge {{ $cls }}">{{ $rec->status }}</span>
                        </td>
                        <td>
                            <div style="display:flex;gap:5px;">
                                <a href="{{ route('maintenance.show', $rec) }}" class="btn btn-secondary btn-sm">👁️</a>
                                <a href="{{ route('maintenance.edit', $rec) }}" class="btn btn-primary btn-sm">✏️</a>
                                <button type="button" class="btn btn-danger btn-sm"
                                    onclick="confirmDelete('{{ route('maintenance.destroy', $rec) }}',
                                        'Delete this maintenance record? This cannot be undone.')">🗑️</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">🔧</div>
                                <div class="empty-title">No maintenance records</div>
                                <div class="empty-desc">
                                    @if(request()->hasAny(['network_device_id','status','technician_name','date_from','date_to']))
                                        No records match your filters.
                                        <a href="{{ route('maintenance.index') }}">Clear filters</a>
                                    @else
                                        Start tracking maintenance by adding a record.
                                    @endif
                                </div>
                                <a href="{{ route('maintenance.create') }}" class="btn btn-warning">Record Maintenance</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($records->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">
                Showing {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}
            </span>
            <ul class="pagination">
                @if($records->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">‹ Prev</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $records->previousPageUrl() }}">‹ Prev</a></li>
                @endif
                @foreach($records->getUrlRange(max(1,$records->currentPage()-2), min($records->lastPage(),$records->currentPage()+2)) as $page => $url)
                    <li class="page-item {{ $records->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach
                @if($records->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $records->nextPageUrl() }}">Next ›</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next ›</span></li>
                @endif
            </ul>
        </div>
    @endif
</div>
@endsection
