<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->merge([
            'amount' => str_replace([' ', ','], ['', '.'], $request->input('amount')),
        ]);

        $validated = $request->validate($this->rules(), $this->messages());

        $project->expenses()->create([
            'date' => $validated['expense_date'],
            'description' => $validated['expense_description'],
            'amount' => $validated['amount'],
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Kulurida lisatud.');
    }

    public function destroy(Expense $expense)
    {
        $project = $expense->project;
        $expense->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Kulurida kustutatud.');
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', ['expense' => $expense]);
    }

    public function update(Request $request, Expense $expense)
    {
        $request->merge([
            'amount' => str_replace([' ', ','], ['', '.'], $request->input('amount')),
        ]);

        $validated = $request->validate($this->rules(), $this->messages());

        $expense->update([
            'date' => $validated['expense_date'],
            'description' => $validated['expense_description'],
            'amount' => $validated['amount'],
        ]);

        return redirect()->route('projects.show', $expense->project)->with('success', 'Kulurida muudetud.');
    }

    private function rules(): array
    {
        return [
            'expense_date' => 'required|date',
            'expense_description' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0|max:99999999.99',
        ];
    }

    private function messages(): array
    {
        return [
            'expense_date.required' => 'Sisesta kuupäev.',
            'expense_description.required' => 'Sisesta kulurida.',
            'expense_description.max' => 'Kulurida on liiga pikk.',
            'amount.required' => 'Sisesta summa.',
            'amount.numeric' => 'Summa peab olema number, nt 340 või 1 250,50.',
            'amount.gt' => 'Summa peab olema suurem kui 0.',
            'amount.max' => 'Summa saab olla kuni 99 999 999,99 €.',
        ];
    }
}
