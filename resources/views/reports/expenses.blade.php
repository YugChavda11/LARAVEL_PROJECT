@extends('layouts.app')
@section('title', 'Maintenance Expenses Report')
@section('page-title', 'Maintenance Expenses Report')
@section('breadcrumb')
    <a href="{{ route('reports.index') }}">Reports</a>
    <span class="sep">›</span><span class="current">Expenses</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">💰 Maintenance Expenses Report</h1>
        <p class="page-subtitle">YR Network Control Center Pvt.Ltd — {{ now()->format('d M Y') }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('reports.expenses.export', request()->query()) }}" class="btn btn-teal">📥 Export CSV</a>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">← Reports</a>
    </div>
</div>

<form method="GET" action="{{ route('reports.expenses') }}">
    <div class="filter-bar">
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
            <a href="{{ route('reports.expenses') }}" class="btn btn-secondary">✕ Clear</a>
        </div>
    </div>
</form>

{{-- Grand Total --}}
<div class="stat-card" style="margin-bottom:24px;max-width:280px;">
    <div class="stat-icon amber">💰</div>
    <div>
        <div class="stat-value">₹{{ number_format($grandTotal, 2) }}</div>
        <div class="stat-label">Grand Total (filtered)</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:28px;">

    {{-- By Device --}}
    <div class="card">
        <div class="card-header"><span class="card-title">🖥️ Cost by Device</span></div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Device</th>
                        <th>Records</th>
                        <th>Total Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($byDevice as $row)
                        <tr>
                            <td>
                                <a href="{{ route('network-devices.show', $row->networkDevice) }}"
                                   style="color:var(--navy-700);font-weight:600;font-size:.875rem;">
                                    {{ $row->networkDevice?->device_name ?? 'Unknown' }}
                                </a>
                            </td>
                            <td>{{ $row->count }}</td>
                            <td><strong>₹{{ number_format($row->total, 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted" style="padding:16px;">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- By Month --}}
    <div class="card">
        <div class="card-header"><span class="card-title">📅 Cost by Month</span></div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Records</th>
                        <th>Total Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($byMonth as $row)
                        <tr>
                            <td style="font-size:.875rem;">
                                {{ \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('M Y') }}
                            </td>
                            <td>{{ $row->count }}</td>
                            <td><strong>₹{{ number_format($row->total, 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted" style="padding:16px;">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Monthly expense chart --}}
@if($byMonth->count() > 0)
<div class="chart-card">
    <div class="chart-title"><span class="chart-icon">📊</span> Monthly Expense Trend</div>
    <div class="chart-container" style="height:260px;">
        <canvas id="expenseChart"></canvas>
    </div>
</div>
@endif

@endsection

@push('scripts')
@if($byMonth->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function(){
    const labels = @json($byMonth->map(fn($r) => \Carbon\Carbon::createFromFormat('Y-m', $r->month)->format('M Y')));
    const costs  = @json($byMonth->pluck('total'));
    new Chart(document.getElementById('expenseChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Expenses (₹)',
                data: costs,
                backgroundColor: '#1a2d4f',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
})();
</script>
@endif
@endpush
