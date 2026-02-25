@extends('layouts.app')
@section('title', 'Edit Category')

@section('content')

<div style="max-width:520px; margin:0 auto;">

    <div style="display:flex; align-items:center; gap:8px; margin-bottom:24px; font-size:14px; color:var(--text-muted);">
        <a href="{{ route('categories.index') }}" style="color:var(--text-muted); text-decoration:none;" onmouseover="this.style.color='var(--accent-light)'" onmouseout="this.style.color='var(--text-muted)'">Categories</a>
        <span>›</span>
        <span style="color:var(--text-primary);">Edit — {{ $category->name }}</span>
    </div>

    <div class="card">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:28px;">
            <div id="iconPreview"
                 style="width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;background:{{ $category->color }}22;border:1px solid {{ $category->color }}44;">
                {{ $category->icon }}
            </div>
            <div>
                <h2 style="font-size:20px; font-weight:700;">Edit Category</h2>
                <p style="font-size:13px; color:var(--text-muted);">
                    {{ $category->expenses_count }} {{ Str::plural('expense', $category->expenses_count) }} linked to this category.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="form-group">
                <label for="name" class="form-label">Category Name *</label>
                <input type="text" id="name" name="name" class="form-control"
                       placeholder="e.g. Gym, Travel, Rent…"
                       value="{{ old('name', $category->name) }}" autocomplete="off">
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- Icon --}}
            <div class="form-group">
                <label for="icon" class="form-label">Icon (Emoji) *</label>
                <input type="text" id="icon" name="icon" class="form-control"
                       placeholder="Paste an emoji…"
                       value="{{ old('icon', $category->icon) }}"
                       oninput="document.getElementById('iconPreview').textContent = this.value || '🏷️'">
                <div style="font-size:12px; color:var(--text-muted); margin-top:6px;">Paste any emoji from your keyboard or emoji picker.</div>
                @error('icon') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- Color --}}
            <div class="form-group">
                <label for="color" class="form-label">Badge Color *</label>
                <div style="display:flex; align-items:center; gap:12px;">
                    <input type="color" id="color" name="color"
                           value="{{ old('color', $category->color) }}"
                           style="width:48px; height:40px; border:none; background:none; cursor:pointer; padding:0; border-radius:8px;"
                           oninput="updateColorPreview(this.value)">
                    <input type="text" id="colorText" class="form-control" style="max-width:140px;"
                           value="{{ old('color', $category->color) }}"
                           oninput="document.getElementById('color').value = this.value; updateColorPreview(this.value)">
                    <div id="colorBadge" class="badge"
                         style="background:{{ $category->color }}22; color:{{ $category->color }}; border:1px solid {{ $category->color }}44; font-size:13px;">
                        Preview
                    </div>
                </div>
                @error('color') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex; gap:12px; margin-top:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">✅ Update Category</button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function updateColorPreview(hex) {
        document.getElementById('colorText').value = hex;
        const badge = document.getElementById('colorBadge');
        badge.style.background  = hex + '22';
        badge.style.color       = hex;
        badge.style.borderColor = hex + '44';
    }
</script>
@endpush
