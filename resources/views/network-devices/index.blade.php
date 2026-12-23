@extends('layouts.app')
@section('title', 'Network Devices')
@section('page-title', 'Network Devices')
@section('breadcrumb')<span class="current">Devices</span>@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🖥️ Network Devices</h1>
        <p class="page-subtitle">Manage all registered network devices</p>
    </div>
    <a href="{{ route('network-devices.create') }}" class="btn btn-teal">➕ Add Device</a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('network-devices.index') }}" id="filterForm">
    <div class="filter-bar">
        <div class="search-box" style="flex:3;">
            <span class="search-icon">🔍</span>
            <input type="text" name="search" class="form-control"
                   placeholder="Search by name, IP, serial number…"
                   value="{{ request('search') }}">
        </div>
        <div class="filter-group">
            <label>Category</label>
            <select name="category_id" class="form-control">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach(['Active','Inactive','Maintenance'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Location</label>
            <input type="text" name="location" class="form-control"
                   value="{{ request('location') }}" placeholder="Filter by location">
        </div>
        <div class="filter-group">
            <label>Manufacturer</label>
            <input type="text" name="manufacturer" class="form-control"
                   value="{{ request('manufacturer') }}" placeholder="Filter by manufacturer">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">🔍 Filter</button>
            <a href="{{ route('network-devices.index') }}" class="btn btn-secondary">✕ Clear</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-header">
        <span class="card-title">
            {{ $devices->total() }} device(s) found
            @if(request()->hasAny(['search','category_id','status','location','manufacturer']))
                <span style="font-size:.75rem;color:var(--text-muted);margin-left:6px;">(filtered)</span>
            @endif
        </span>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Device Name</th>
                    <th>IP Address</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devices as $device)
                    <tr>
                        <td>
                            @if($device->image_url)
                                <img src="{{ $device->image_url }}" alt="{{ $device->device_name }}" class="device-thumb">
                            @else
                                <div class="device-thumb-placeholder" title="No image">🖥️</div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('network-devices.show', $device) }}"
                               style="color:var(--navy-700);font-weight:600;">
                                {{ $device->device_name }}
                            </a>
                            @if($device->manufacturer)
                                <div style="font-size:.75rem;color:var(--text-muted);">{{ $device->manufacturer }}</div>
                            @endif
                        </td>
                        <td style="font-family:monospace;font-size:.85rem;">{{ $device->ip_address }}</td>
                        <td>
                            <span class="badge badge-secondary">
                                {{ $device->category?->icon }} {{ $device->category?->name ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td style="font-size:.85rem;">{{ $device->location ?? '—' }}</td>
                        <td>
                            @php
                                $cls = match($device->status){
                                    'Active'=>'badge-active','Inactive'=>'badge-inactive',default=>'badge-maintenance'
                                };
                            @endphp
                            <span class="badge {{ $cls }}">{{ $device->status }}</span>
                        </td>
                        <td>
                            <div style="display:flex;gap:5px;">
                                <a href="{{ route('network-devices.show', $device) }}"
                                   class="btn btn-secondary btn-sm" title="View">👁️</a>
                                <a href="{{ route('network-devices.edit', $device) }}"
                                   class="btn btn-primary btn-sm" title="Edit">✏️</a>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    onclick="confirmDelete('{{ route('network-devices.destroy', $device) }}',
                                        'Delete device \'{{ addslashes($device->device_name) }}\'? Associated image will also be removed.')"
                                    title="Delete">🗑️</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">🖥️</div>
                                <div class="empty-title">No devices found</div>
                                <div class="empty-desc">
                                    @if(request()->hasAny(['search','category_id','status','location','manufacturer']))
                                        No devices match your filters. <a href="{{ route('network-devices.index') }}">Clear filters</a>.
                                    @else
                                        Add your first network device to get started.
                                    @endif
                                </div>
                                <a href="{{ route('network-devices.create') }}" class="btn btn-teal">Add First Device</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($devices->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">
                Showing {{ $devices->firstItem() }}–{{ $devices->lastItem() }} of {{ $devices->total() }} devices
            </span>
            <ul class="pagination">
                @if($devices->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">‹ Prev</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $devices->previousPageUrl() }}">‹ Prev</a></li>
                @endif

                @foreach($devices->getUrlRange(max(1,$devices->currentPage()-2), min($devices->lastPage(),$devices->currentPage()+2)) as $page => $url)
                    <li class="page-item {{ $devices->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                @if($devices->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $devices->nextPageUrl() }}">Next ›</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next ›</span></li>
                @endif
            </ul>
        </div>
    @endif
</div>
@endsection