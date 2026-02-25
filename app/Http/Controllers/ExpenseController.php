<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->to);
        }

        $expenses = $query->orderByDesc('date')->get();

        // Stats
        $totalSpent  = Expense::sum('amount');
        $thisMonth   = Expense::whereMonth('date', now()->month)
                              ->whereYear('date', now()->year)
                              ->sum('amount');
        $count       = Expense::count();
        $topCategory = Expense::selectRaw('category_id, SUM(amount) as total')
                              ->with('category')
                              ->groupBy('category_id')
                              ->orderByDesc('total')
                              ->first();

        $categories = Category::orderBy('name')->get();

        return view('expenses.index', compact(
            'expenses', 'totalSpent', 'thisMonth', 'count', 'topCategory', 'categories'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'date'        => 'required|date',
        ]);

        Expense::create($request->only('title', 'amount', 'category_id', 'description', 'date'));

        return redirect()->route('expenses.index')->with('success', 'Expense added successfully!');
    }

    public function edit(Expense $expense)
    {
        $categories = Category::orderBy('name')->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'date'        => 'required|date',
        ]);

        $expense->update($request->only('title', 'amount', 'category_id', 'description', 'date'));

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }
}
