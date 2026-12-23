@extends('layouts.app')
@section('title', 'Add Network Device')
@section('page-title', 'Add Network Device')
@section('breadcrumb')
    <a href="{{ route('network-devices.index') }}">Devices</a>
    <span class="sep">›</span><span class="current">Add</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">➕ Add Network Device</h1>
        <p class="page-subtitle">Register a new network device in the system</p>
    </div>
    <a href="{{ route('network-devices.index') }}" class="btn btn-secondary">← Back to Devices</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <span class="alert-icon">❌</span>
        <div>
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    </div>
@endif

<form action="{{ route('network-devices.store') }}" method="POST" enctype="multipart/form-data" id="deviceForm">
    @csrf

    {{-- Section: Basic Information --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">📋 Basic Information</span></div>
        <div class="card-body">
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-label" for="device_name">Device Name <span class="required">*</span></label>
                    <input type="text" id="device_name" name="device_name"
                           class="form-control {{ $errors->has('device_name') ? 'is-invalid' : '' }}"
                           value="{{ old('device_name') }}" required maxlength="100"
                           placeholder="e.g. Core Router 01">
                    @error('device_name')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="ip_address">IP Address <span class="required">*</span></label>
                    <input type="text" id="ip_address" name="ip_address"
                           class="form-control {{ $errors->has('ip_address') ? 'is-invalid' : '' }}"
                           value="{{ old('ip_address') }}" required
                           placeholder="192.168.1.1">
                    @error('ip_address')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="category_id">Category <span class="required">*</span></label>
                    <select id="category_id" name="category_id"
                            class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}" required>
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->icon }} {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status <span class="required">*</span></label>
                    <select id="status" name="status"
                            class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" required>
                        @foreach($statuses as $s)
                            <option value="{{ $s }}" {{ old('status', 'Active') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="location">Location</label>
                    <input type="text" id="location" name="location"
                           class="form-control" value="{{ old('location') }}"
                           maxlength="150" placeholder="e.g. Server Room A">
                </div>

                <div class="form-group">
                    <label class="form-label" for="manufacturer">Manufacturer</label>
                    <input type="text" id="manufacturer" name="manufacturer"
                           class="form-control" value="{{ old('manufacturer') }}"
                           maxlength="100" placeholder="e.g. Cisco">
                </div>

                <div class="form-group">
                    <label class="form-label" for="model_number">Model Number</label>
                    <input type="text" id="model_number" name="model_number"
                           class="form-control" value="{{ old('model_number') }}"
                           maxlength="100" placeholder="e.g. ISR4321">
                </div>

                <div class="form-group">
                    <label class="form-label" for="serial_number">Serial Number</label>
                    <input type="text" id="serial_number" name="serial_number"
                           class="form-control {{ $errors->has('serial_number') ? 'is-invalid' : '' }}"
                           value="{{ old('serial_number') }}" maxlength="100">
                    @error('serial_number')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="purchase_date">Purchase Date</label>
                    <input type="date" id="purchase_date" name="purchase_date"
                           class="form-control" value="{{ old('purchase_date') }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="warranty_expiry_date">Warranty Expiry</label>
                    <input type="date" id="warranty_expiry_date" name="warranty_expiry_date"
                           class="form-control {{ $errors->has('warranty_expiry_date') ? 'is-invalid' : '' }}"
                           value="{{ old('warranty_expiry_date') }}">
                    @error('warranty_expiry_date')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group full">
                    <label class="form-label" for="description">Description / Notes</label>
                    <textarea id="description" name="description"
                              class="form-control" rows="3" maxlength="1000"
                              placeholder="Additional notes about this device…">{{ old('description') }}</textarea>
                </div>

            </div>
        </div>
    </div>

    {{-- Section: Device Image --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">📷 Device Image (optional)</span></div>
        <div class="card-body">
            <div class="file-upload-area" id="uploadArea">
                <input type="file" id="image" name="image"
                       accept=".jpg,.jpeg,.png,.webp"
                       onchange="previewImage(this)">
                <div id="uploadPlaceholder">
                    <div class="file-upload-icon">📷</div>
                    <div class="file-upload-text">
                        <strong>Click to upload</strong> or drag & drop<br>
                        JPG, JPEG, PNG, WEBP — max 2 MB
                    </div>
                </div>
            </div>
            <div id="imagePreviewWrap" style="display:none;" class="image-preview-box">
                <img id="imagePreview" src="" alt="Preview">
                <button type="button" class="image-preview-remove"
                        onclick="clearImage()" title="Remove">✕</button>
            </div>
            @error('image')<span class="invalid-feedback" style="display:flex;margin-top:8px;">⚠ {{ $message }}</span>@enderror
        </div>
    </div>

    <div style="display:flex;gap:12px;">
        <button type="submit" class="btn btn-teal btn-lg">💾 Save Device</button>
        <a href="{{ route('network-devices.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
    </div>

</form>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const wrap = document.getElementById('imagePreviewWrap');
    const img  = document.getElementById('imagePreview');
    const ph   = document.getElementById('uploadPlaceholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            wrap.style.display = 'inline-block';
            ph.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function clearImage() {
    document.getElementById('image').value = '';
    document.getElementById('imagePreviewWrap').style.display = 'none';
    document.getElementById('uploadPlaceholder').style.display = 'block';
}
// Drag over highlight
const area = document.getElementById('uploadArea');
area.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('drag-over'); });
area.addEventListener('dragleave', () => area.classList.remove('drag-over'));
area.addEventListener('drop', e => { area.classList.remove('drag-over'); });
</script>
@endpush