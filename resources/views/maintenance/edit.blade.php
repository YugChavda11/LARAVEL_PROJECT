@extends('layouts.app')
@section('title', 'Edit Maintenance Record')
@section('page-title', 'Edit Maintenance Record')
@section('breadcrumb')
    <a href="{{ route('maintenance.index') }}">Maintenance</a>
    <span class="sep">›</span>
    <a href="{{ route('maintenance.show', $maintenance) }}">#{{ $maintenance->id }}</a>
    <span class="sep">›</span><span class="current">Edit</span>
@endsection

@section('content')
<div style="max-width:700px;">
    <div class="page-header">
        <div>
            <h1 class="page-title">✏️ Edit Maintenance Record #{{ $maintenance->id }}</h1>
        </div>
        <a href="{{ route('maintenance.show', $maintenance) }}" class="btn btn-secondary">← Back</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <span class="alert-icon">❌</span>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('maintenance.update', $maintenance) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid" style="gap:18px;">

                    <div class="form-group full">
                        <label class="form-label" for="network_device_id">Network Device <span class="required">*</span></label>
                        <select id="network_device_id" name="network_device_id" class="form-control" required>
                            @foreach($devices as $d)
                                <option value="{{ $d->id }}"
                                    {{ old('network_device_id', $maintenance->network_device_id) == $d->id ? 'selected' : '' }}>
                                    {{ $d->device_name }} ({{ $d->ip_address }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="maintenance_date">Maintenance Date <span class="required">*</span></label>
                        <input type="date" id="maintenance_date" name="maintenance_date"
                               class="form-control"
                               value="{{ old('maintenance_date', $maintenance->maintenance_date->format('Y-m-d')) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            @foreach($statuses as $s)
                                <option value="{{ $s }}"
                                    {{ old('status', $maintenance->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="technician_name">Technician Name <span class="required">*</span></label>
                        <input type="text" id="technician_name" name="technician_name"
                               class="form-control" required maxlength="100"
                               value="{{ old('technician_name', $maintenance->technician_name) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="repair_cost">Repair Cost (₹) <span class="required">*</span></label>
                        <input type="number" id="repair_cost" name="repair_cost"
                               class="form-control" required min="0" step="0.01"
                               value="{{ old('repair_cost', $maintenance->repair_cost) }}">
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="issue_description">Issue Description <span class="required">*</span></label>
                        <textarea id="issue_description" name="issue_description"
                                  class="form-control" rows="3" required maxlength="1000">{{ old('issue_description', $maintenance->issue_description) }}</textarea>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="action_taken">Action Taken</label>
                        <textarea id="action_taken" name="action_taken"
                                  class="form-control" rows="3" maxlength="1000">{{ old('action_taken', $maintenance->action_taken) }}</textarea>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes"
                                  class="form-control" rows="2" maxlength="1000">{{ old('notes', $maintenance->notes) }}</textarea>
                    </div>

                </div>

                <div style="display:flex;gap:10px;margin-top:20px;">
                    <button type="submit" class="btn btn-primary">💾 Update Record</button>
                    <a href="{{ route('maintenance.show', $maintenance) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
