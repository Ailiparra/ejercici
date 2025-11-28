<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::orderBy('date', 'desc')->get();
        $total = $expenses->sum('amount');
        
        return view('expenses.index', compact('expenses', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'string|max:50',
            'date' => 'required|date'
        ]);

        Expense::create($request->all());
        return redirect('/gastos');
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        $expense->update($request->all());
        return redirect('/gastos');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect('/gastos');
    }
}
