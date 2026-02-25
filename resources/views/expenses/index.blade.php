@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- ===== STAT CARDS ===== --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:28px;">

    {{-- Total Spent --}}
    <div class="card" style="position:relative; overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;background:rgba(124,58,237,0.1);border-radius:50%;"></div>
        <div style="font-size:28px; margin-bottom:8px;">💳</div>
        <div style="font-size:13px; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Total Spent</div>
        <div style="font-size:28px; font-weight:800; margin-top:6px; color:var(--accent-light);">
            ₹{{ number_format($totalSpent, 2) }}
        </div>
        <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">All time</div>
    </div>

    {{-- This Month --}}
    <div class="card" style="position:relative; overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;background:rgba(34,197,94,0.08);border-radius:50%;"></div>
        <div style="font-size:28px; margin-bottom:8px;">📅</div>
        <div style="font-size:13px; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">This Month</div>
        <div style="font-size:28px; font-weight:800; margin-top:6px; color:#4ade80;">
            ₹{{ number_format($thisMonth, 2) }}
        </div>
        <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">{{ now()->format('F Y') }}</div>
    </div>

    {{-- Total Entries --}}
    <div class="card" style="position:relative; overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;background:rgba(251,146,60,0.08);border-radius:50%;"></div>
        <div style="font-size:28px; margin-bottom:8px;">📋</div>
        <div style="font-size:13px; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Expenses</div>
        <div style="font-size:28px; font-weight:800; margin-top:6px; color:#fb923c;">
            {{ $count }}
        </div>
        <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Total entries</div>
    </div>

    {{-- Top Category --}}
    <div class="card" style="position:relative; overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:80px;height:80px;background:rgba(244,114,182,0.08);border-radius:50%;"></div>
        <div style="font-size:28px; margin-bottom:8px;">🏆</div>
        <div style="font-size:13px; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Top Category</div>
        <div style="font-size:22px; font-weight:800; margin-top:6px; color:#f472b6;">
            {{ $topCategory ? $topCategory->category : '—' }}
        </div>
        <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">
            {{ $topCategory ? '₹'.number_format($topCategory->total, 2) : 'No data yet' }}
        </div>
    </div>
</div>

{{-- ===== FILTER + TABLE CARD ===== --}}
<div class="card">

    {{-- Header row --}}
    <div class="flex items-center justify-between" style="margin-bottom:20px;">
        <div>
            <h3 style="font-size:17px; font-weight:700;">All Expenses</h3>
            <p class="text-sm text-muted" style="margin-top:2px;">{{ $expenses->count() }} record(s) shown</p>
        </div>
        <a href="{{ route('expenses.create') }}" class="btn btn-primary">
            ➕ Add Expense
        </a>
    </div>

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('expenses.index') }}"
          style="display:grid; grid-template-columns:1fr 1fr 1fr auto; gap:12px; margin-bottom:20px; padding:16px; background:var(--bg-base); border-radius:var(--radius-sm); border:1px solid var(--border);">

        <div>
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label">From Date</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>

        <div>
            <label class="form-label">To Date</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>

        <div style="display:flex; align-items:flex-end; gap:8px;">
            <button type="submit" class="btn btn-primary btn-sm">🔍 Filter</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-outline btn-sm">✕</a>
        </div>
    </form>

    {{-- Table --}}
    @if($expenses->isEmpty())
        <div style="text-align:center; padding:60px 20px;">
            <div style="font-size:60px; margin-bottom:16px;">📭</div>
            <h3 style="font-size:18px; font-weight:700; margin-bottom:8px;">No expenses found</h3>
            <p class="text-muted text-sm" style="margin-bottom:24px;">
                {{ request()->hasAny(['category','from','to']) ? 'Try clearing your filters.' : 'Start by adding your first expense.' }}
            </p>
            <a href="{{ route('expenses.create') }}" class="btn btn-primary">➕ Add First Expense</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $i => $expense)
                    <tr>
                        <td class="text-muted text-sm">{{ $i + 1 }}</td>
                        <td style="font-weight:600;">{{ $expense->title }}</td>
                        <td>
                            @if($expense->category)
                            <span class="badge" style="background:{{ $expense->category->color }}22; color:{{ $expense->category->color }}; border:1px solid {{ $expense->category->color }}44;">
                                {{ $expense->category->icon }} {{ $expense->category->name }}
                            </span>
                            @else
                            <span class="text-muted text-sm">—</span>
                            @endif
                        </td>
                        <td class="text-muted text-sm">{{ $expense->date->format('d M Y') }}</td>
                        <td>
                            <span class="amount amount-neg">−₹{{ number_format($expense->amount, 2) }}</span>
                        </td>
                        <td class="text-muted text-sm" style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $expense->description ?: '—' }}
                        </td>
                        <td style="text-align:right;">
                            <div style="display:flex; justify-content:flex-end; gap:8px;">
                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-outline btn-sm">✏️ Edit</a>
                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="openConfirm({{ $expense->id }}, '{{ addslashes($expense->title) }}')">
                                    🗑️ Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Summary footer --}}
        <div style="padding:16px 16px 0; border-top:1px solid var(--border); margin-top:4px; display:flex; justify-content:space-between; align-items:center; font-size:13px; color:var(--text-muted);">
            <span>Showing {{ $expenses->count() }} expense(s)</span>
            <span style="font-weight:700; color:var(--accent-light); font-size:15px;">
                Total: ₹{{ number_format($expenses->sum('amount'), 2) }}
            </span>
        </div>
    @endif
</div>

{{-- ===== DELETE CONFIRM MODAL ===== --}}
<div class="confirm-overlay" id="deleteOverlay">
    <div class="confirm-box">
        <div class="confirm-icon">🗑️</div>
        <h3>Delete Expense?</h3>
        <p id="confirmText">This action cannot be undone.</p>
        <div class="confirm-actions">
            <button class="btn btn-outline" onclick="closeConfirm()">Cancel</button>
            <form id="deleteForm" method="POST" style="margin:0;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openConfirm(id, title) {
        document.getElementById('deleteOverlay').classList.add('show');
        document.getElementById('deleteForm').action = '/expenses/' + id;
        document.getElementById('confirmText').textContent = 'Delete "' + title + '"? This cannot be undone.';
    }
    function closeConfirm() {
        document.getElementById('deleteOverlay').classList.remove('show');
    }
    document.getElementById('deleteOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeConfirm();
    });
</script>
@endpush
