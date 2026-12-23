@extends('layouts.app')
@section('title', 'Add Category')
@section('page-title', 'Add Category')
@section('breadcrumb')
    <a href="{{ route('categories.index') }}">Categories</a>
    <span class="sep">›</span><span class="current">Add</span>
@endsection

@section('content')
<div style="max-width:600px;">
    <div class="page-header">
        <div>
            <h1 class="page-title">➕ Add Category</h1>
            <p class="page-subtitle">Create a new device category</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <span class="alert-icon">❌</span>
                    <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="form-group" style="margin-bottom:18px;">
                    <label class="form-label" for="name">Category Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name"
                           class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           value="{{ old('name') }}" required maxlength="100"
                           placeholder="e.g. Router">
                    @error('name')
                        <span class="invalid-feedback">⚠ {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:18px;">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description"
                              class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              rows="3" maxlength="500"
                              placeholder="Brief description of this device category">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="invalid-feedback">⚠ {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:24px;">
                    <label class="form-label" for="icon">Icon (emoji or text)</label>
                    <input type="text" id="icon" name="icon"
                           class="form-control {{ $errors->has('icon') ? 'is-invalid' : '' }}"
                           value="{{ old('icon') }}" maxlength="50"
                           placeholder="🌐">
                    <p class="form-hint">Enter an emoji or short text to represent this category.</p>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-teal">💾 Save Category</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
