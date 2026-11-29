@extends('layouts.app')

@section('title', 'Lisa uus objekt')

@section('content')
    <a href="{{ route('projects.index') }}" class="underline">← Tagasi objektide juurde</a>

    <h1 class="text-3xl font-bold mt-4 mb-6">Lisa uus objekt</h1>

    <form method="POST" action="{{ route('projects.store') }}"
          class="bg-white border border-gray-300 rounded p-6 flex flex-col gap-4 max-w-xl">
        @csrf

        <div class="flex flex-col gap-1">
            <label for="name" class="font-semibold">Objekti nimetus</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   class="border border-gray-400 rounded px-3 py-2">
            @error('name')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="client_name" class="font-semibold">Tellija nimi</label>
            <input type="text" id="client_name" name="client_name" value="{{ old('client_name') }}"
                   class="border border-gray-400 rounded px-3 py-2">
            @error('client_name')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="description" class="font-semibold">Kirjeldus <span class="font-normal text-gray-600">(valikuline)</span></label>
            <textarea id="description" name="description" rows="3"
                      class="border border-gray-400 rounded px-3 py-2">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-4">
            <div class="flex flex-col gap-1">
                <label for="budget" class="font-semibold">Kogu maksumus (€)</label>
                <input type="text" inputmode="decimal" id="budget" name="budget" value="{{ old('budget') }}"
                       class="border border-gray-400 rounded px-3 py-2 w-48">
                @error('budget')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="start_date" class="font-semibold">Alguse kuupäev</label>
                <input type="date" id="start_date" name="start_date"
                       value="{{ old('start_date', now()->format('Y-m-d')) }}"
                       class="border border-gray-400 rounded px-3 py-2">
                @error('start_date')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-6 py-2 rounded bg-gray-900 text-white font-semibold">Salvesta</button>
            <a href="{{ route('projects.index') }}" class="px-6 py-2 rounded border border-gray-900 font-semibold">Tühista</a>
        </div>
    </form>
@endsection
