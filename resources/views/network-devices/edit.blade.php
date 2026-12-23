@extends('layouts.app')
@section('title', 'Edit: ' . $device->device_name)
@section('page-title', 'Edit Device')
@section('breadcrumb')
    <a href="{{ route('network-devices.index') }}">Devices</a>
    <span class="sep">›</span>
    <a href="{{ route('network-devices.show', $device) }}">{{ $device->device_name }}</a>
    <span class="sep">›</span><span class="current">Edit</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">✏️ Edit: {{ $device->device_name }}</h1>
        <p class="page-subtitle">Update device information</p>
    </div>
    <a href="{{ route('network-devices.show', $device) }}" class="btn btn-secondary">← Back to Device</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <span class="alert-icon">❌</span>
        <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    </div>
@endif

<form action="{{ route('network-devices.update', $device) }}" method="POST"
      enctype="multipart/form-data" id="deviceForm">
    @csrf
    @method('PUT')

    {{-- Section: Basic Information --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">📋 Basic Information</span></div>
        <div class="card-body">
            <div class="form-grid">

                <div class="form-group">
                    <label class="form-label" for="device_name">Device Name <span class="required">*</span></label>
                    <input type="text" id="device_name" name="device_name"
                           class="form-control {{ $errors->has('device_name') ? 'is-invalid' : '' }}"
                           value="{{ old('device_name', $device->device_name) }}" required maxlength="100">
                    @error('device_name')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="ip_address">IP Address <span class="required">*</span></label>
                    <input type="text" id="ip_address" name="ip_address"
                           class="form-control {{ $errors->has('ip_address') ? 'is-invalid' : '' }}"
                           value="{{ old('ip_address', $device->ip_address) }}" required>
                    @error('ip_address')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="category_id">Category <span class="required">*</span></label>
                    <select id="category_id" name="category_id"
                            class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}" required>
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $device->category_id) == $cat->id ? 'selected' : '' }}>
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
                            <option value="{{ $s }}"
                                {{ old('status', $device->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="location">Location</label>
                    <input type="text" id="location" name="location"
                           class="form-control" value="{{ old('location', $device->location) }}" maxlength="150">
                </div>

                <div class="form-group">
                    <label class="form-label" for="manufacturer">Manufacturer</label>
                    <input type="text" id="manufacturer" name="manufacturer"
                           class="form-control" value="{{ old('manufacturer', $device->manufacturer) }}" maxlength="100">
                </div>

                <div class="form-group">
                    <label class="form-label" for="model_number">Model Number</label>
                    <input type="text" id="model_number" name="model_number"
                           class="form-control" value="{{ old('model_number', $device->model_number) }}" maxlength="100">
                </div>

                <div class="form-group">
                    <label class="form-label" for="serial_number">Serial Number</label>
                    <input type="text" id="serial_number" name="serial_number"
                           class="form-control {{ $errors->has('serial_number') ? 'is-invalid' : '' }}"
                           value="{{ old('serial_number', $device->serial_number) }}" maxlength="100">
                    @error('serial_number')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="purchase_date">Purchase Date</label>
                    <input type="date" id="purchase_date" name="purchase_date"
                           class="form-control"
                           value="{{ old('purchase_date', $device->purchase_date?->format('Y-m-d')) }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="warranty_expiry_date">Warranty Expiry</label>
                    <input type="date" id="warranty_expiry_date" name="warranty_expiry_date"
                           class="form-control {{ $errors->has('warranty_expiry_date') ? 'is-invalid' : '' }}"
                           value="{{ old('warranty_expiry_date', $device->warranty_expiry_date?->format('Y-m-d')) }}">
                    @error('warranty_expiry_date')<span class="invalid-feedback">⚠ {{ $message }}</span>@enderror
                </div>

                <div class="form-group full">
                    <label class="form-label" for="description">Description / Notes</label>
                    <textarea id="description" name="description" class="form-control"
                              rows="3" maxlength="1000">{{ old('description', $device->description) }}</textarea>
                </div>

            </div>
        </div>
    </div>

    {{-- Section: Device Image --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">📷 Device Image</span></div>
        <div class="card-body">

            {{-- Show existing image --}}
            @if($device->image_url)
                <div style="margin-bottom:16px;">
                    <p class="form-hint" style="margin-bottom:8px;">Current image:</p>
                    <div class="image-preview-box" id="existingImageWrap">
                        <img src="{{ $device->image_url }}" alt="{{ $device->device_name }}" id="existingImage">
                        <button type="button" class="image-preview-remove"
                                onclick="requestRemoveImage()" title="Remove existing image">✕</button>
                    </div>
                    <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                </div>
            @endif

            {{-- Upload new image --}}
            <div class="file-upload-area" id="uploadArea">
                <input type="file" id="image" name="image"
                       accept=".jpg,.jpeg,.png,.webp"
                       onchange="previewNewImage(this)">
                <div id="uploadPlaceholder">
                    <div class="file-upload-icon">📷</div>
                    <div class="file-upload-text">
                        <strong>{{ $device->image_url ? 'Upload a replacement image' : 'Click to upload an image' }}</strong><br>
                        JPG, JPEG, PNG, WEBP — max 2 MB
                    </div>
                </div>
            </div>
            <div id="newImagePreviewWrap" style="display:none;margin-top:12px;" class="image-preview-box">
                <img id="newImagePreview" src="" alt="New image preview">
                <button type="button" class="image-preview-remove"
                        onclick="clearNewImage()" title="Cancel new image">✕</button>
            </div>

            @error('image')<span class="invalid-feedback" style="display:flex;margin-top:8px;">⚠ {{ $message }}</span>@enderror
        </div>
    </div>

    <div style="display:flex;gap:12px;">
        <button type="submit" class="btn btn-primary btn-lg">💾 Update Device</button>
        <a href="{{ route('network-devices.show', $device) }}" class="btn btn-secondary btn-lg">Cancel</a>
    </div>

</form>
@endsection

@push('scripts')
<script>
function requestRemoveImage() {
    document.getElementById('removeImageFlag').value = '1';
    const wrap = document.getElementById('existingImageWrap');
    if (wrap) { wrap.style.opacity = '.3'; wrap.style.textDecoration = 'line-through'; }
    document.querySelector('[onclick="requestRemoveImage()"]').textContent = '↩ Undo';
    document.querySelector('[onclick="requestRemoveImage()"]').onclick = () => {
        document.getElementById('removeImageFlag').value = '0';
        wrap.style.opacity = '1';
        wrap.style.textDecoration = '';
    };
}
function previewNewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('newImagePreview').src = e.target.result;
            document.getElementById('newImagePreviewWrap').style.display = 'inline-block';
            document.getElementById('uploadPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function clearNewImage() {
    document.getElementById('image').value = '';
    document.getElementById('newImagePreviewWrap').style.display = 'none';
    document.getElementById('uploadPlaceholder').style.display = 'block';
}
const area = document.getElementById('uploadArea');
area.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('drag-over'); });
area.addEventListener('dragleave', () => area.classList.remove('drag-over'));
area.addEventListener('drop',     () => area.classList.remove('drag-over'));
</script>
@endpush