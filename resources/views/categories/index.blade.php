@extends('layouts.app')
@section('title', 'Categories')

@section('content')

<div class="flex items-center justify-between" style="margin-bottom:28px;">
    <div>
        <h3 style="font-size:20px; font-weight:700;">Categories</h3>
        <p class="text-sm text-muted" style="margin-top:4px;">{{ $categories->count() }} categories defined</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">➕ Add Category</a>
</div>

{{-- Error flash --}}
@if(session('error'))
    <div class="alert alert-error" style="margin-bottom:24px;">⚠️ {{ session('error') }}</div>
@endif

<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:20px;">
    @forelse($categories as $category)
    <div class="card" style="position:relative; overflow:hidden; border-top:3px solid {{ $category->color }};">

        {{-- Glow blob --}}
        <div style="position:absolute;top:-24px;right:-24px;width:80px;height:80px;background:{{ $category->color }}18;border-radius:50%;pointer-events:none;"></div>

        <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:12px;">
            <div style="width:48px;height:48px;border-radius:12px;background:{{ $category->color }}22;display:flex;align-items:center;justify-content:center;font-size:24px;border:1px solid {{ $category->color }}44;">
                {{ $category->icon }}
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline btn-sm">✏️</a>
                <form method="POST" action="{{ route('categories.destroy', $category) }}" style="margin:0;" onsubmit="return confirm('Delete &quot;{{ addslashes($category->name) }}&quot;?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                </form>
            </div>
        </div>

        <h4 style="font-size:16px; font-weight:700; margin-bottom:4px;">{{ $category->name }}</h4>
        <p class="text-sm text-muted">
            {{ $category->expenses_count }}
            {{ Str::plural('expense', $category->expenses_count) }} linked
        </p>

        {{-- Color swatch --}}
        <div style="margin-top:12px; display:flex; align-items:center; gap:8px;">
            <span style="width:14px;height:14px;border-radius:50%;background:{{ $category->color }};display:inline-block;"></span>
            <span style="font-size:11px; color:var(--text-muted); font-family:monospace;">{{ $category->color }}</span>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1; text-align:center; padding:60px 20px;">
        <div style="font-size:60px; margin-bottom:16px;">🏷️</div>
        <h3 style="font-size:18px; font-weight:700; margin-bottom:8px;">No categories yet</h3>
        <p class="text-muted text-sm" style="margin-bottom:24px;">Create your first category to start tagging expenses.</p>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">➕ Add First Category</a>
    </div>
    @endforelse
</div>

{{-- Delete confirm overlay (reused by delete buttons above via onsubmit confirm) --}}

@endsection
