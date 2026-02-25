@extends('layouts.app')
@section('title', 'Edit Expense')

@section('content')

<div style="max-width:640px; margin:0 auto;">

    {{-- Breadcrumb --}}
    <div style="display:flex; align-items:center; gap:8px; margin-bottom:24px; font-size:14px; color:var(--text-muted);">
        <a href="{{ route('expenses.index') }}" style="color:var(--text-muted); text-decoration:none;" onmouseover="this.style.color='var(--accent-light)'" onmouseout="this.style.color='var(--text-muted)'">Dashboard</a>
        <span>›</span>
        <span style="color:var(--text-primary);">Edit Expense</span>
    </div>

    <div class="card">
        <div style="display:flex; align-items:center; gap:14px; margin-bottom:28px;">
            <div style="width:48px; height:48px; background:linear-gradient(135deg,#f59e0b,#fb923c); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; box-shadow:0 0 20px rgba(245,158,11,0.25);">
                ✏️
            </div>
            <div>
                <h2 style="font-size:20px; font-weight:700;">Edit Expense</h2>
                <p style="font-size:13px; color:var(--text-muted);">Update the details for <strong style="color:var(--text-primary);">{{ $expense->title }}</strong>.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('expenses.update', $expense) }}">
            @csrf
            @method('PUT')

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                {{-- Title --}}
                <div class="form-group" style="grid-column:1/-1;">
                    <label for="title" class="form-label">Expense Title *</label>
                    <input type="text"
                           id="title"
                           name="title"
                           class="form-control"
                           placeholder="e.g. Grocery shopping…"
                           value="{{ old('title', $expense->title) }}"
                           autocomplete="off">
                    @error('title') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                {{-- Amount --}}
                <div class="form-group">
                    <label for="amount" class="form-label">Amount (₹) *</label>
                    <div style="position:relative;">
                        <span style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-weight:600; font-size:15px;">₹</span>
                        <input type="number"
                               id="amount"
                               name="amount"
                               class="form-control"
                               style="padding-left:32px;"
                               placeholder="0.00"
                               step="0.01"
                               min="0.01"
                               value="{{ old('amount', $expense->amount) }}">
                    </div>
                    @error('amount') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                {{-- Date --}}
                <div class="form-group">
                    <label for="date" class="form-label">Date *</label>
                    <input type="date"
                           id="date"
                           name="date"
                           class="form-control"
                           value="{{ old('date', $expense->date->format('Y-m-d')) }}">
                    @error('date') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                {{-- Category --}}
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Category *</label>
                    @php $selected = old('category_id', $expense->category_id); @endphp
                    <div id="categoryGrid" style="display:grid; grid-template-columns:repeat(4,1fr); gap:10px;">
                        @foreach($categories as $cat)
                        <label style="cursor:pointer;">
                            <input type="radio" name="category_id" value="{{ $cat->id }}"
                                   style="display:none;"
                                   {{ $selected == $cat->id ? 'checked' : '' }}
                                   onchange="selectCategory(this)">
                            <div class="cat-chip {{ $selected == $cat->id ? 'selected' : '' }}"
                                 data-val="{{ $cat->id }}"
                                 data-color="{{ $cat->color }}"
                                 style="
                                    padding: 12px 8px;
                                    border-radius: var(--radius-sm);
                                    border: 1px solid var(--border);
                                    text-align: center;
                                    font-size: 13px;
                                    font-weight: 600;
                                    color: var(--text-secondary);
                                    background: var(--bg-base);
                                    transition: var(--transition);
                                 ">
                                <div style="font-size:22px; margin-bottom:4px;">{{ $cat->icon }}</div>
                                {{ $cat->name }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <input type="hidden" id="categoryHidden" name="category_id" value="{{ $selected }}">
                    @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                {{-- Description --}}
                <div class="form-group" style="grid-column:1/-1;">
                    <label for="description" class="form-label">Description (optional)</label>
                    <textarea id="description"
                              name="description"
                              class="form-control"
                              placeholder="Add any extra notes…">{{ old('description', $expense->description) }}</textarea>
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                </div>

            </div>

            <div style="display:flex; gap:12px; margin-top:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">
                    ✅ Update Expense
                </button>
                <a href="{{ route('expenses.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .cat-chip.selected {
        border-color: var(--accent) !important;
        background: rgba(124,58,237,0.15) !important;
        color: var(--accent-light) !important;
        box-shadow: 0 0 0 2px rgba(124,58,237,0.2);
    }
    .cat-chip:hover {
        border-color: var(--accent-light) !important;
        color: var(--accent-light) !important;
    }
</style>
<script>
    function selectCategory(radio) {
        document.querySelectorAll('.cat-chip').forEach(c => c.classList.remove('selected'));
        radio.parentElement.querySelector('.cat-chip').classList.add('selected');
        document.getElementById('categoryHidden').value = radio.value;
    }

    document.querySelectorAll('.cat-chip').forEach(chip => {
        chip.addEventListener('click', function () {
            const val = this.dataset.val;
            document.querySelectorAll('.cat-chip').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            document.getElementById('categoryHidden').value = val;
            document.querySelectorAll('input[name="category"]').forEach(r => {
                r.checked = r.value === val;
            });
        });
    });
</script>
@endpush
