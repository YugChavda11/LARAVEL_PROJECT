@extends('layouts.app')
@section('title', 'Record Maintenance')
@section('page-title', 'Record Maintenance')
@section('breadcrumb')
    <a href="{{ route('maintenance.index') }}">Maintenance</a>
    <span class="sep">›</span><span class="current">Record</span>
@endsection

@section('content')
<div style="max-width:700px;">
    <div class="page-header">
        <div>
            <h1 class="page-title">🔧 Record Maintenance</h1>
            <p class="page-subtitle">Log a new maintenance event for a network device</p>
        </div>
        <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <span class="alert-icon">❌</span>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('maintenance.store') }}" method="POST">
                @csrf

                <div class="form-grid" style="gap:18px;">

                    <div class="form-group full">
                        <label class="form-label" for="network_device_id">Network Device <span class="required">*</span></label>
                        <select id="network_device_id" name="network_device_id"
                                class="form-control {{ $errors->has('network_device_id') ? 'is-invalid' : '' }}" required>
                            <option value="">— Select Device —</option>
                            @foreach($devices as $d)
                                <option value="{{ $d->id }}"
                                    {{ old('network_device_id', $selectedDevice) == $d->id ? 'selected' : '' }}>
                                    {{ $d->device_name }} ({{ $d->ip_address }})
                                </option>
                            @endforeach
                        </select>
                        @error('network_device_id')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="maintenance_date">Maintenance Date <span class="required">*</span></label>
                        <input type="date" id="maintenance_date" name="maintenance_date"
                               class="form-control {{ $errors->has('maintenance_date') ? 'is-invalid' : '' }}"
                               value="{{ old('maintenance_date', now()->format('Y-m-d')) }}" required>
                        @error('maintenance_date')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status"
                                class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" required>
                            @foreach($statuses as $s)
                                <option value="{{ $s }}" {{ old('status', 'Pending') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="technician_name">Technician Name <span class="required">*</span></label>
                        <input type="text" id="technician_name" name="technician_name"
                               class="form-control {{ $errors->has('technician_name') ? 'is-invalid' : '' }}"
                               value="{{ old('technician_name') }}" required maxlength="100"
                               placeholder="e.g. Ravi Kumar">
                        @error('technician_name')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="repair_cost">Repair Cost (₹) <span class="required">*</span></label>
                        <input type="number" id="repair_cost" name="repair_cost"
                               class="form-control {{ $errors->has('repair_cost') ? 'is-invalid' : '' }}"
                               value="{{ old('repair_cost', '0.00') }}"
                               min="0" step="0.01" required>
                        @error('repair_cost')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="issue_description">Issue Description <span class="required">*</span></label>
                        <textarea id="issue_description" name="issue_description"
                                  class="form-control {{ $errors->has('issue_description') ? 'is-invalid' : '' }}"
                                  rows="3" required maxlength="1000"
                                  placeholder="Describe the issue or problem observed…">{{ old('issue_description') }}</textarea>
                        @error('issue_description')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="action_taken">Action Taken</label>
                        <textarea id="action_taken" name="action_taken"
                                  class="form-control" rows="3" maxlength="1000"
                                  placeholder="Describe what was done to resolve the issue…">{{ old('action_taken') }}</textarea>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes"
                                  class="form-control" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
                    </div>

                </div>

                <div style="display:flex;gap:10px;margin-top:20px;">
                    <button type="submit" class="btn btn-warning">💾 Save Record</button>
                    <a href="{{ route('maintenance.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
