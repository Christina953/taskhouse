@extends('layouts.app')

@section('title', 'Muuda objekti')

@section('content')
    <a href="{{ route('projects.show', $project) }}" class="underline">← Tagasi objekti juurde</a>

    <div class="flex flex-wrap items-center justify-between gap-4 mt-4 mb-6 max-w-xl">
        <h1 class="text-3xl font-bold">Muuda objekti</h1>

        <div class="flex flex-wrap gap-2">
            @if ($project->status === 'active')
                <form method="POST" action="{{ route('projects.finish', $project) }}"
                    onsubmit="return confirm('Kas märkida objekt {{ $project->name }} lõpetatuks? Lõpetamise kuupäevaks salvestatakse tänane kuupäev.');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 rounded border border-gray-900 font-semibold hover:bg-gray-200">
                        Märgi lõpetatuks
                    </button>
                </form>
            @endif

            <form method="POST" action="{{ route('projects.destroy', $project) }}"
                onsubmit="return confirm('Kas oled kindel, et soovid objekti {{ $project->name }} kustutada? Koos sellega kustuvad {{ $project->workEntries()->count() }} tööd ja {{ $project->expenses()->count() }} kulu. Kustutamist ei saa tagasi võtta.');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded border border-red-700 text-red-700 font-semibold hover:bg-red-50">
                    Kustuta objekt
                </button>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('projects.update', $project) }}"
        class="bg-white border border-gray-300 rounded p-6 flex flex-col gap-4 max-w-xl">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-1">
            <label for="name" class="font-semibold">Objekti nimetus</label>
            <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}"
                class="border border-gray-400 rounded px-3 py-2">
            @error('name')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="client_name" class="font-semibold">Tellija nimi</label>
            <input type="text" id="client_name" name="client_name"
                value="{{ old('client_name', $project->client_name) }}" class="border border-gray-400 rounded px-3 py-2">
            @error('client_name')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1">
            <label for="description" class="font-semibold">Kirjeldus <span
                    class="font-normal text-gray-600">(valikuline)</span></label>
            <textarea id="description" name="description" rows="3" class="border border-gray-400 rounded px-3 py-2">{{ old('description', $project->description) }}</textarea>
            @error('description')
                <p class="text-red-700 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-4">
            <div class="flex flex-col gap-1">
                <label for="budget" class="font-semibold">Kogu maksumus (€)</label>
                <input type="text" inputmode="decimal" id="budget" name="budget"
                    value="{{ old('budget', number_format($project->budget, 2, ',', ' ')) }}"
                    class="border border-gray-400 rounded px-3 py-2 w-48">
                @error('budget')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="start_date" class="font-semibold">Alguse kuupäev</label>
                <input type="date" id="start_date" name="start_date"
                    value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"
                    class="border border-gray-400 rounded px-3 py-2">
                @error('start_date')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            @if ($project->status === 'finished')
                <div class="flex flex-col gap-1">
                    <label for="end_date" class="font-semibold">Lõpetamise kuupäev</label>
                    <input type="date" id="end_date" name="end_date"
                        value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}"
                        class="border border-gray-400 rounded px-3 py-2">
                    @error('end_date')
                        <p class="text-red-700 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="px-6 py-2 rounded bg-gray-900 text-white font-semibold">Salvesta</button>
            <a href="{{ route('projects.show', $project) }}"
                class="px-6 py-2 rounded border border-gray-900 font-semibold">Tühista</a>
        </div>
    </form>
@endsection
