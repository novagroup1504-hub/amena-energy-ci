<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::with(['category', 'creator'])
            ->orderByDesc('date')
            ->paginate(25);

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = ExpenseCategory::active()->orderBy('name')->get();
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'        => ['required', 'date', 'before_or_equal:today'],
            'category_id' => ['required', 'exists:expense_categories,id'],
            'amount'      => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'reference'   => ['nullable', 'string', 'max:100'],
        ]);

        Expense::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('expenses.index')
            ->with('success', 'Dépense enregistrée.');
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::active()->orderBy('name')->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'date'        => ['required', 'date', 'before_or_equal:today'],
            'category_id' => ['required', 'exists:expense_categories,id'],
            'amount'      => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'reference'   => ['nullable', 'string', 'max:100'],
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Dépense mise à jour.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')
            ->with('success', 'Dépense supprimée.');
    }
}
