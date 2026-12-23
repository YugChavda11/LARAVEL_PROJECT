@extends('layouts.app')
@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('breadcrumb')
    <a href="{{ route('categories.index') }}">Categories</a>
    <span class="sep">›</span><span class="current">Edit</span>
@endsection

@section('content')
<div style="max-width:600px;">
    <div class="page-header">
        <div>
            <h1 class="page-title">✏️ Edit: {{ $category->name }}</h1>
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

            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group" style="margin-bottom:18px;">
                    <label class="form-label" for="name">Category Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name"
                           class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           value="{{ old('name', $category->name) }}" required maxlength="100">
                    @error('name')
                        <span class="invalid-feedback">⚠ {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:18px;">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description"
                              class="form-control" rows="3" maxlength="500">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="form-group" style="margin-bottom:24px;">
                    <label class="form-label" for="icon">Icon (emoji or text)</label>
                    <input type="text" id="icon" name="icon"
                           class="form-control" value="{{ old('icon', $category->icon) }}" maxlength="50">
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">💾 Update Category</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
