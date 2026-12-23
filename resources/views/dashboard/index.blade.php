@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Summary cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">🖥️</div>
        <div>
            <div class="stat-value">{{ $totalDevices }}</div>
            <div class="stat-label">Total Devices</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div>
            <div class="stat-value">{{ $activeDevices }}</div>
            <div class="stat-label">Active Devices</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">❌</div>
        <div>
            <div class="stat-value">{{ $inactiveDevices }}</div>
            <div class="stat-label">Inactive Devices</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber">🔧</div>
        <div>
            <div class="stat-value">{{ $maintenanceDevices }}</div>
            <div class="stat-label">Under Maintenance</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal">🗂️</div>
        <div>
            <div class="stat-value">{{ $totalCategories }}</div>
            <div class="stat-label">Categories</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">⏳</div>
        <div>
            <div class="stat-value">{{ $pendingMaint }}</div>
            <div class="stat-label">Pending Maintenance</div>
        </div>
    </div>
</div>

{{-- Quick actions --}}
<h3 style="font-size:.85rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Quick Actions</h3>
<div class="quick-actions" style="margin-bottom:28px;">
    <a href="{{ route('network-devices.create') }}" class="quick-action-card">
        <span class="quick-action-icon">➕</span>
        <span class="quick-action-label">Add Device</span>
    </a>
    <a href="{{ route('categories.create') }}" class="quick-action-card">
        <span class="quick-action-icon">🗂️</span>
        <span class="quick-action-label">Add Category</span>
    </a>
    <a href="{{ route('maintenance.create') }}" class="quick-action-card">
        <span class="quick-action-icon">🔧</span>
        <span class="quick-action-label">Record Maintenance</span>
    </a>
    <a href="{{ route('reports.index') }}" class="quick-action-card">
        <span class="quick-action-icon">📊</span>
        <span class="quick-action-label">View Reports</span>
    </a>
    <a href="{{ route('network-devices.index') }}" class="quick-action-card">
        <span class="quick-action-icon">🔍</span>
        <span class="quick-action-label">Browse Devices</span>
    </a>
    <a href="{{ route('reports.devices.export') }}" class="quick-action-card">
        <span class="quick-action-icon">📥</span>
        <span class="quick-action-label">Export CSV</span>
    </a>
</div>

{{-- Charts grid --}}
<div class="charts-grid" style="margin-bottom:28px;">

    {{-- Doughnut: Status distribution --}}
    <div class="chart-card">
        <div class="chart-title"><span class="chart-icon">🍩</span> Device Status Distribution</div>
        <div class="chart-container" style="height:260px;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    {{-- Bar: Devices by category --}}
    <div class="chart-card">
        <div class="chart-title"><span class="chart-icon">📊</span> Devices by Category</div>
        <div class="chart-container" style="height:260px;">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>

    {{-- Pie: Active vs Inactive --}}
    <div class="chart-card">
        <div class="chart-title"><span class="chart-icon">🥧</span> Active vs Inactive Devices</div>
        <div class="chart-container" style="height:260px;">
            <canvas id="activeChart"></canvas>
        </div>
    </div>

    {{-- Line: Monthly maintenance count --}}
    <div class="chart-card">
        <div class="chart-title"><span class="chart-icon">📈</span> Monthly Maintenance Activity</div>
        <div class="chart-container" style="height:260px;">
            <canvas id="maintLineChart"></canvas>
        </div>
    </div>

</div>

{{-- Monthly expenses bar chart (full width) --}}
<div class="chart-card" style="margin-bottom:28px;">
    <div class="chart-title"><span class="chart-icon">💰</span> Monthly Maintenance Expenses (Last 12 Months)</div>
    <div class="chart-container" style="height:260px;">
        <canvas id="expenseChart"></canvas>
    </div>
</div>

{{-- Two-column bottom --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

    {{-- Recent Devices --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">🖥️ Recent Devices</span>
            <a href="{{ route('network-devices.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Device</th>
                        <th>Category</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentDevices as $d)
                        <tr>
                            <td>
                                <a href="{{ route('network-devices.show', $d) }}"
                                   style="color:var(--navy-700);font-weight:600;">
                                    {{ $d->device_name }}
                                </a>
                                <div style="font-size:.75rem;color:var(--text-muted);">{{ $d->ip_address }}</div>
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ $d->category?->name ?? '—' }}</span>
                            </td>
                            <td>
                                @php
                                    $cls = match($d->status){
                                        'Active'=>'badge-active','Inactive'=>'badge-inactive',default=>'badge-maintenance'
                                    };
                                @endphp
                                <span class="badge {{ $cls }}">{{ $d->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted" style="padding:20px;">No devices yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Maintenance --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title">🔧 Recent Maintenance</span>
            <a href="{{ route('maintenance.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Device</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMaintenance as $m)
                        <tr>
                            <td>
                                <a href="{{ route('maintenance.show', $m) }}"
                                   style="color:var(--navy-700);font-weight:600;">
                                    {{ $m->networkDevice?->device_name ?? 'Unknown' }}
                                </a>
                                <div style="font-size:.75rem;color:var(--text-muted);">{{ $m->technician_name }}</div>
                            </td>
                            <td style="white-space:nowrap;font-size:.82rem;">
                                {{ $m->maintenance_date->format('d M Y') }}
                            </td>
                            <td>
                                @php
                                    $cls = match($m->status){
                                        'Completed'=>'badge-completed','In Progress'=>'badge-inprogress',default=>'badge-pending'
                                    };
                                @endphp
                                <span class="badge {{ $cls }}">{{ $m->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted" style="padding:20px;">No maintenance records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    // Data from controller (safely encoded)
    const statusData = @json($statusCounts);
    const catData    = @json($devicesByCategory);
    const months     = @json($months);

    const NAVY  = '#1a2d4f';
    const TEAL  = '#0d9488';
    const GREEN = '#16a34a';
    const RED   = '#dc2626';
    const AMBER = '#d97706';
    const BLUE  = '#2563eb';
    const opts  = { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ position:'bottom' } } };

    // 1. Status doughnut
    const statusLabels = Object.keys(statusData);
    const statusValues = Object.values(statusData);
    const statusColors = statusLabels.map(s => s==='Active'?GREEN:s==='Inactive'?RED:AMBER);

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: { labels: statusLabels, datasets:[{ data:statusValues, backgroundColor:statusColors, borderWidth:2 }] },
        options: { ...opts, cutout:'65%' }
    });

    // 2. Category bar
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: catData.map(c=>c.name),
            datasets:[{ label:'Devices', data:catData.map(c=>c.count),
                backgroundColor: TEAL, borderRadius:5 }]
        },
        options: { ...opts, plugins:{ legend:{display:false} }, scales:{ y:{ beginAtZero:true, ticks:{precision:0} } } }
    });

    // 3. Active vs Inactive pie
    const activeCount   = statusData['Active']    ?? 0;
    const inactiveCount = statusData['Inactive']  ?? 0;
    const maintCount    = statusData['Maintenance']?? 0;
    new Chart(document.getElementById('activeChart'), {
        type: 'pie',
        data: {
            labels: ['Active', 'Inactive', 'Maintenance'],
            datasets:[{ data:[activeCount, inactiveCount, maintCount],
                backgroundColor:[GREEN, RED, AMBER], borderWidth:2 }]
        },
        options: opts
    });

    // 4. Monthly maintenance line
    const monthLabels = Object.values(months).map(m=>m.label);
    const monthCounts = Object.values(months).map(m=>m.count);
    new Chart(document.getElementById('maintLineChart'), {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets:[{ label:'Maintenance Tasks', data:monthCounts,
                borderColor:TEAL, backgroundColor:'rgba(13,148,136,.1)',
                fill:true, tension:.4, pointBackgroundColor:TEAL }]
        },
        options: { ...opts, plugins:{ legend:{display:false} }, scales:{ y:{ beginAtZero:true, ticks:{precision:0} } } }
    });

    // 5. Monthly expenses bar
    const monthCosts = Object.values(months).map(m=>m.cost);
    new Chart(document.getElementById('expenseChart'), {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets:[{ label:'Expenses (₹)', data:monthCosts,
                backgroundColor:NAVY, borderRadius:5 }]
        },
        options: {
            responsive:true, maintainAspectRatio:false,
            plugins:{ legend:{display:false} },
            scales:{ y:{ beginAtZero:true } }
        }
    });

})();
</script>
@endpush
