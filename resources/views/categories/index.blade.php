@extends('layouts.app')
@section('title', 'Categories')
@section('page-title', 'Category Management')
@section('breadcrumb')<span class="current">Categories</span>@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🗂️ Categories</h1>
        <p class="page-subtitle">Manage network device categories</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-teal">➕ Add Category</a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Devices</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td style="font-size:1.4rem;">{{ $cat->icon ?? '📁' }}</td>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td style="max-width:300px;color:var(--text-muted);font-size:.85rem;">
                            {{ $cat->description ?? '—' }}
                        </td>
                        <td>
                            <a href="{{ route('categories.show', $cat) }}"
                               class="badge badge-secondary">
                                {{ $cat->network_devices_count }} device(s)
                            </a>
                        </td>
                        <td style="font-size:.82rem;color:var(--text-muted);white-space:nowrap;">
                            {{ $cat->created_at->format('d M Y') }}
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('categories.show', $cat) }}"
                                   class="btn btn-secondary btn-sm" title="View">👁️</a>
                                <a href="{{ route('categories.edit', $cat) }}"
                                   class="btn btn-primary btn-sm" title="Edit">✏️</a>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    onclick="confirmDelete('{{ route('categories.destroy', $cat) }}',
                                        'Delete category \'{{ addslashes($cat->name) }}\'? This cannot be undone.')"
                                    title="Delete">🗑️</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">🗂️</div>
                                <div class="empty-title">No categories yet</div>
                                <div class="empty-desc">Create your first device category to get started.</div>
                                <a href="{{ route('categories.create') }}" class="btn btn-teal">Add Category</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">
                Showing {{ $categories->firstItem() }}–{{ $categories->lastItem() }} of {{ $categories->total() }}
            </span>
            <ul class="pagination">
                @if($categories->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">‹</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $categories->previousPageUrl() }}">‹</a></li>
                @endif
                @foreach($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                    <li class="page-item {{ $categories->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach
                @if($categories->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $categories->nextPageUrl() }}">›</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">›</span></li>
                @endif
            </ul>
        </div>
    @endif
</div>
@endsection
