@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports & Exports')
@section('breadcrumb')<span class="current">Reports</span>@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">📊 Reports & Exports</h1>
        <p class="page-subtitle">Analyse data and export reports as CSV</p>
    </div>
</div>

{{-- Summary Cards --}}
<div class="stats-grid" style="margin-bottom:28px;">
    <div class="stat-card">
        <div class="stat-icon blue">🖥️</div>
        <div>
            <div class="stat-value">{{ $summary['total_devices'] }}</div>
            <div class="stat-label">Total Devices</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div>
            <div class="stat-value">{{ $summary['active_devices'] }}</div>
            <div class="stat-label">Active</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">❌</div>
        <div>
            <div class="stat-value">{{ $summary['inactive_devices'] }}</div>
            <div class="stat-label">Inactive</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber">🔧</div>
        <div>
            <div class="stat-value">{{ $summary['maintenance_devices'] }}</div>
            <div class="stat-label">Under Maintenance</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal">🗂️</div>
        <div>
            <div class="stat-value">{{ $summary['total_categories'] }}</div>
            <div class="stat-label">Categories</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">💰</div>
        <div>
            <div class="stat-value">₹{{ number_format($summary['total_cost'], 0) }}</div>
            <div class="stat-label">Total Maint. Cost</div>
        </div>
    </div>
</div>

{{-- Report Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">

    <div class="card">
        <div class="card-header"><span class="card-title">🖥️ Device Inventory</span></div>
        <div class="card-body">
            <p style="font-size:.875rem;color:var(--text-muted);margin-bottom:16px;">
                Full list of all registered network devices with detailed information and status.
            </p>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('reports.devices') }}" class="btn btn-primary btn-sm">View Report</a>
                <a href="{{ route('reports.devices.export') }}" class="btn btn-secondary btn-sm">📥 CSV</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">🔧 Maintenance History</span></div>
        <div class="card-body">
            <p style="font-size:.875rem;color:var(--text-muted);margin-bottom:16px;">
                Complete maintenance log with technician details, costs, and resolution status.
            </p>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('reports.maintenance') }}" class="btn btn-primary btn-sm">View Report</a>
                <a href="{{ route('reports.maintenance.export') }}" class="btn btn-secondary btn-sm">📥 CSV</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">🗂️ Category Summary</span></div>
        <div class="card-body">
            <p style="font-size:.875rem;color:var(--text-muted);margin-bottom:16px;">
                Device distribution by category with count breakdown.
            </p>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('reports.categories') }}" class="btn btn-primary btn-sm">View Report</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">💰 Maintenance Expenses</span></div>
        <div class="card-body">
            <p style="font-size:.875rem;color:var(--text-muted);margin-bottom:16px;">
                Cost breakdown by device and month. Filter by date range.
            </p>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('reports.expenses') }}" class="btn btn-primary btn-sm">View Report</a>
                <a href="{{ route('reports.expenses.export') }}" class="btn btn-secondary btn-sm">📥 CSV</a>
            </div>
        </div>
    </div>

</div>
@endsection
