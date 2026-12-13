@extends('layouts.app')

@section('title', 'Objektid')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Objektid</h1>
        <a href="{{ route('projects.create') }}" class="px-4 py-2 rounded bg-gray-900 text-white font-semibold">+ Lisa uus
            objekt</a>
    </div>

    <section class="flex flex-col gap-3">
        <h2 class="text-xl font-bold">Käimasolevad objektid</h2>

        <div class="bg-white border border-gray-300 rounded overflow-x-auto">
            <table class="w-full table-fixed min-w-[640px]">
                <thead class="bg-gray-200 text-left">
                    <tr>
                        <th class="px-4 py-3 w-1/4">Objekt</th>
                        <th class="px-4 py-3 w-1/5">Tellija</th>
                        <th class="px-4 py-3 w-1/4">Algus</th>
                        <th class="px-4 py-3 text-right">Eelarve</th>
                        <th class="px-4 py-3 w-24"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activeProjects as $project)
                        <tr class="border-t border-gray-200">
                            <td class="px-4 py-3 font-semibold">
                                <a href="{{ route('projects.show', $project) }}" class="underline">{{ $project->name }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $project->client_name }}</td>
                            <td class="px-4 py-3">{{ $project->start_date?->format('d.m.Y') ?? '–' }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($project->budget, 2, ',', ' ') }} €</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('projects.edit', $project) }}" class="underline">Muuda</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-gray-600">Käimasolevaid objekte pole.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="flex flex-col gap-3 mt-8">
        <h2 class="text-xl font-bold">Lõpetatud objektid</h2>

        <div class="bg-white border border-gray-300 rounded overflow-x-auto">
            <table class="w-full table-fixed min-w-[640px]">
                <thead class="bg-gray-200 text-left">
                    <tr>
                        <th class="px-4 py-3 w-1/4">Objekt</th>
                        <th class="px-4 py-3 w-1/5">Tellija</th>
                        <th class="px-4 py-3 w-1/4">Periood</th>
                        <th class="px-4 py-3 text-right">Eelarve</th>
                        <th class="px-4 py-3 w-24"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($finishedProjects as $project)
                        <tr class="border-t border-gray-200">
                            <td class="px-4 py-3 font-semibold">
                                <a href="{{ route('projects.show', $project) }}" class="underline">{{ $project->name }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $project->client_name }}</td>
                            <td class="px-4 py-3">{{ $project->start_date?->format('d.m.Y') ?? '–' }} –
                                {{ $project->end_date?->format('d.m.Y') ?? '–' }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($project->budget, 2, ',', ' ') }} €</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('projects.edit', $project) }}" class="underline">Muuda</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-gray-600">Lõpetatud objekte pole.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
