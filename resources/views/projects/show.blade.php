@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <a href="{{ route('projects.index') }}" class="underline">← Tagasi objektide juurde</a>

    <div class="flex flex-wrap items-start justify-between gap-4 mt-4 mb-6">
        <div class="flex flex-col gap-1">
            <h1 class="text-3xl font-bold">{{ $project->name }}</h1>
            <p class="text-gray-600">
                Tellija: {{ $project->client_name }} ·
                Algus: {{ $project->start_date?->format('d.m.Y') ?? '–' }} ·
                {{ $project->status === 'active' ? 'Käimas' : 'Lõpetatud ' . $project->end_date?->format('d.m.Y') }}
            </p>
            @if ($project->description)
                <p class="text-gray-600">{{ $project->description }}</p>
            @endif
        </div>
        <a href="{{ route('projects.edit', $project) }}" class="px-4 py-2 rounded border border-gray-900 font-semibold hover:bg-gray-200">Muuda</a>
    </div>

    {{-- Tehtud tööd --}}
    <section class="flex flex-col gap-3">
        <h2 class="text-xl font-bold">Tehtud tööd</h2>

        <div class="bg-white border border-gray-300 rounded overflow-x-auto">
            <table class="w-full min-w-[640px]">
                <thead class="bg-gray-200 text-left">
                    <tr>
                        <th class="px-4 py-3">Kuupäev</th>
                        <th class="px-4 py-3">Töömees</th>
                        <th class="px-4 py-3">Kirjeldus</th>
                        <th class="px-4 py-3 text-right">Tunnid</th>
                        <th class="px-4 py-3 text-right">Maksumus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($project->workEntries->sortByDesc('date') as $entry)
                        <tr class="border-t border-gray-200">
                            <td class="px-4 py-3">{{ $entry->date->format('d.m.Y') }}</td>
                            <td class="px-4 py-3">{{ $entry->worker->name }}</td>
                            <td class="px-4 py-3">{{ $entry->description }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($entry->hours, 2, ',', ' ') }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($entry->cost(), 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-gray-600">Tehtud töid pole veel lisatud.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Kulud --}}
    <section class="flex flex-col gap-3 mt-8">
        <h2 class="text-xl font-bold">Kulud (materjalid ja teenused)</h2>

        <div class="bg-white border border-gray-300 rounded overflow-x-auto">
            <table class="w-full min-w-[480px]">
                <thead class="bg-gray-200 text-left">
                    <tr>
                        <th class="px-4 py-3">Kuupäev</th>
                        <th class="px-4 py-3">Kulurida</th>
                        <th class="px-4 py-3 text-right">Summa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($project->expenses->sortByDesc('date') as $expense)
                        <tr class="border-t border-gray-200">
                            <td class="px-4 py-3">{{ $expense->date->format('d.m.Y') }}</td>
                            <td class="px-4 py-3">{{ $expense->description }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($expense->amount, 2, ',', ' ') }} €</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-gray-600">Kulusid pole veel lisatud.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
