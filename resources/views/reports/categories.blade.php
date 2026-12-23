@extends('layouts.app')
@section('title', 'Category Summary Report')
@section('page-title', 'Category Summary Report')
@section('breadcrumb')
    <a href="{{ route('reports.index') }}">Reports</a>
    <span class="sep">›</span><span class="current">Category Summary</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🗂️ Category Summary Report</h1>
        <p class="page-subtitle">YR Network Control Center Pvt.Ltd — {{ now()->format('d M Y') }}</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-secondary">← Reports</a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">{{ $categories->count() }} categor{{ $categories->count() === 1 ? 'y' : 'ies' }}</span>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Total Devices</th>
                    <th>Active</th>
                    <th>Inactive</th>
                    <th>Maintenance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    @php
                        $active   = $cat->networkDevices->where('status','Active')->count();
                        $inactive = $cat->networkDevices->where('status','Inactive')->count();
                        $maint    = $cat->networkDevices->where('status','Maintenance')->count();
                    @endphp
                    <tr>
                        <td style="font-size:1.3rem;">{{ $cat->icon ?? '📁' }}</td>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td style="font-size:.85rem;color:var(--text-muted);">{{ Str::limit($cat->description ?? '—', 50) }}</td>
                        <td><strong>{{ $cat->network_devices_count }}</strong></td>
                        <td><span class="badge badge-active">{{ $active }}</span></td>
                        <td><span class="badge badge-inactive">{{ $inactive }}</span></td>
                        <td><span class="badge badge-maintenance">{{ $maint }}</span></td>
                        <td>
                            <a href="{{ route('categories.show', $cat) }}" class="btn btn-secondary btn-sm">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state"><div class="empty-icon">🗂️</div><div class="empty-title">No categories found</div></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
