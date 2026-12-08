<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $categories = ExpenseCategory::orderBy('type')->orderBy('name')->get();
        return view('expense-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('expense-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:100', 'unique:expense_categories,name'],
            'type'   => ['required', 'in:route,gasoil,supplementaire'],
            'active' => ['boolean'],
        ]);

        ExpenseCategory::create([
            'name'   => $validated['name'],
            'type'   => $validated['type'],
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('expense-categories.index')
            ->with('success', 'Catégorie créée.');
    }

    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('expense-categories.edit', compact('expenseCategory'));
    }

    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:100', 'unique:expense_categories,name,' . $expenseCategory->id],
            'type'   => ['required', 'in:route,gasoil,supplementaire'],
            'active' => ['boolean'],
        ]);

        $expenseCategory->update([
            'name'   => $validated['name'],
            'type'   => $validated['type'],
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('expense-categories.index')
            ->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(ExpenseCategory $expenseCategory)
    {
        if ($expenseCategory->expenses()->exists()) {
            return back()->with('error', 'Cette catégorie est utilisée par des dépenses. Désactivez-la plutôt.');
        }

        $expenseCategory->delete();
        return redirect()->route('expense-categories.index')
            ->with('success', 'Catégorie supprimée.');
    }
}
