@extends('layouts.app')

@section('content')
    <a href="{{ route('projects.show', $workEntry->project) }}" class="underline">← Tagasi objekti juurde</a>

    <h1 class="text-3xl font-bold mt-6 mb-1">Muuda tehtud tööd</h1>
    <p class="text-gray-600 mb-6">Objekt: {{ $workEntry->project->name }}</p>

    <form method="POST" action="{{ route('work-entries.update', $workEntry) }}"
        class="bg-white border border-gray-300 rounded p-4 flex flex-col gap-4 max-w-xl">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-1">
            <label for="date" class="font-semibold">Kuupäev</label>
            <input type="date" id="date" name="date" value="{{ old('date', $workEntry->date->format('Y-m-d')) }}"
                class="border border-gray-400 rounded px-3 py-2">
            @error('date')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="worker_id" class="font-semibold">Töömees</label>
            <select id="worker_id" name="worker_id" class="border border-gray-400 rounded px-3 py-2">
                @foreach ($workers as $worker)
                    <option value="{{ $worker->id }}" @selected(old('worker_id', $workEntry->worker_id) == $worker->id)>
                        {{ $worker->name }} ({{ number_format($worker->hourly_rate, 2, ',', ' ') }} €/h)
                    </option>
                @endforeach
            </select>
            @error('worker_id')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="hours" class="font-semibold">Tunnid</label>
            <input type="text" inputmode="decimal" id="hours" name="hours"
                value="{{ old('hours', $workEntry->hours) }}" class="border border-gray-400 rounded px-3 py-2 w-32">
            @error('hours')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="description" class="font-semibold">Kirjeldus <span
                    class="font-normal text-gray-600">(valikuline)</span></label>
            <input type="text" id="description" name="description"
                value="{{ old('description', $workEntry->description) }}" class="border border-gray-400 rounded px-3 py-2">
            @error('description')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex flex-col gap-1">
            <p class="text-gray-600">See töö on salvestatud tunnihinnaga
                {{ number_format($workEntry->hourly_rate, 2, ',', ' ') }} €/h.</p>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="update_rate" value="1">
                Kasuta uut tunnihinda
            </label>
        </div>

        <div class="flex gap-4 items-center">
            <button type="submit"
                class="px-6 py-2 rounded bg-gray-900 hover:bg-gray-700 text-white font-semibold">Salvesta</button>
            <a href="{{ route('projects.show', $workEntry->project) }}" class="underline">Tühista</a>
        </div>
    </form>
@endsection
