@extends('layouts.app')

@section('content')
    <a href="{{ route('projects.show', $expense->project) }}" class="underline">← Tagasi objekti juurde</a>

    <h1 class="text-3xl font-bold mt-6 mb-1">Muuda kulu</h1>
    <p class="text-gray-600 mb-6">Objekt: {{ $expense->project->name }}</p>

    <form method="POST" action="{{ route('expenses.update', $expense) }}"
        class="bg-white border border-gray-300 rounded p-4 flex flex-col gap-4 max-w-xl">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-1">
            <label for="expense_date" class="font-semibold">Kuupäev</label>
            <input type="date" id="expense_date" name="expense_date"
                value="{{ old('expense_date', $expense->date->format('Y-m-d')) }}"
                class="border border-gray-400 rounded px-3 py-2">
            @error('expense_date')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="expense_description" class="font-semibold">Kulurida</label>
            <input type="text" id="expense_description" name="expense_description"
                value="{{ old('expense_description', $expense->description) }}"
                class="border border-gray-400 rounded px-3 py-2">
            @error('expense_description')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="amount" class="font-semibold">Summa (€)</label>
            <input type="text" inputmode="decimal" id="amount" name="amount"
                value="{{ old('amount', $expense->amount) }}" class="border border-gray-400 rounded px-3 py-2 w-32">
            @error('amount')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4 items-center">
            <button type="submit"
                class="px-6 py-2 rounded bg-gray-900 hover:bg-gray-700 text-white font-semibold">Salvesta</button>
            <a href="{{ route('projects.show', $expense->project) }}" class="underline">Tühista</a>
        </div>
    </form>
@endsection
