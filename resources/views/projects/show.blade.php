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
        <div class="flex items-center gap-3">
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
            <a href="{{ route('projects.edit', $project) }}"
                class="px-4 py-2 rounded border border-gray-900 font-semibold hover:bg-gray-200">Muuda objekti andmeid</a>
        </div>
    </div>

    @php $percent = $project->usedPercent(); @endphp

    <section class="mb-8 bg-white border border-gray-300 rounded p-4">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div>
                <p class="text-sm text-gray-600">Eelarve</p>
                <p class="text-lg font-semibold">
                    @if ($project->budget <= 0)
                        Puudub
                    @else
                        {{ number_format($project->budget, 2, ',', ' ') }} €
                    @endif
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Kulunud kokku</p>
                <p class="text-lg font-semibold">{{ number_format($project->totalCost(), 2, ',', ' ') }} €</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Jääk</p>
                <p
                    class="text-lg font-semibold {{ $project->budget > 0 && $project->remaining() < 0 ? 'text-red-700' : '' }}">
                    @if ($project->budget <= 0)
                        —
                    @else
                        {{ number_format($project->remaining(), 2, ',', ' ') }} €
                    @endif
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Kasutatud</p>
                <p class="text-lg font-semibold">
                    @if ($project->usedPercent() === null)
                        —
                    @else
                        {{ number_format($project->usedPercent(), 0) }}%
                    @endif
                </p>
            </div>
        </div>
        @if ($project->budget > 0)
            <div class="mt-4 h-3 bg-gray-200 rounded">
                <div class="h-3 rounded {{ $project->usedPercent() > 100 ? 'bg-red-600' : 'bg-gray-900' }}"
                    style="width: {{ min(100, $project->usedPercent()) }}%"></div>
            </div>
        @endif
    </section>

    {{-- Tehtud tööd --}}
    <section class="flex flex-col gap-3">
        <h2 class="text-xl font-bold">Tehtud tööd</h2>

        <div class="bg-white border border-gray-300 rounded overflow-x-auto">
            <table class="w-full min-w-160">
                <thead class="bg-gray-200 text-left">
                    <tr>
                        <th class="px-4 py-3">Kuupäev</th>
                        <th class="px-4 py-3">Töömees</th>
                        <th class="px-4 py-3">Kirjeldus</th>
                        <th class="px-4 py-3 text-right">Tunnid</th>
                        <th class="px-4 py-3 text-right">Maksumus</th>
                        <th class="px-4 py-3 w-24"></th>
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
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('work-entries.edit', $entry) }}" class="underline text-sm">Muuda</a>

                                    <form method="POST" action="{{ route('work-entries.destroy', $entry) }}"
                                        onsubmit="return confirm('Kas kustutada see töö?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-700 hover:text-red-900 underline text-sm">Kustuta</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-gray-600">Tehtud töid pole veel lisatud.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-400 font-semibold">
                        <td colspan="3" class="px-4 py-3">Kokku</td>
                        <td class="px-4 py-3 text-right">
                            {{ number_format($project->workEntries->sum('hours'), 2, ',', ' ') }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($project->laborCost(), 2, ',', ' ') }} €</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <form method="POST" action="{{ route('work-entries.store', $project) }}"
            class="bg-white border border-gray-300 rounded p-4 flex flex-wrap items-start gap-4">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="date" class="font-semibold">Kuupäev</label>
                <input type="date" id="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}"
                    class="border border-gray-400 rounded px-3 py-2">
                @error('date')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="worker_id" class="font-semibold">Töömees</label>
                <select id="worker_id" name="worker_id" class="border border-gray-400 rounded px-3 py-2 bg-white">
                    @foreach ($workers as $worker)
                        <option value="{{ $worker->id }}" @selected(old('worker_id', $workers->min('id')) == $worker->id)>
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
                <input type="text" inputmode="decimal" id="hours" name="hours" value="{{ old('hours') }}"
                    class="border border-gray-400 rounded px-3 py-2 w-24">
                @error('hours')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1 grow">
                <label for="description" class="font-semibold">Kirjeldus <span
                        class="font-normal text-gray-600">(valikuline)</span></label>
                <input type="text" id="description" name="description" value="{{ old('description') }}"
                    class="border border-gray-400 rounded px-3 py-2">
            </div>

            <button type="submit"
                class="mt-7 px-6 py-2 rounded bg-gray-900 hover:bg-gray-700 text-white font-semibold">Lisa töö</button>
        </form>
    </section>

    @if ($project->workEntries->isNotEmpty())
        <section class="mt-8 mb-8">
            <h2 class="text-xl font-bold mb-3">Töömehed sellel objektil</h2>
            <div class="bg-white border border-gray-300 rounded overflow-x-auto">
                <table class="w-full table-fixed">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left">Töömees</th>
                            <th class="px-4 py-3 text-right w-32">Tunnid</th>
                            <th class="px-4 py-3 text-right w-40">Maksumus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project->workerSummary() as $row)
                            <tr class="border-t border-gray-200">
                                <td class="px-4 py-3">{{ $row['worker']->name }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['hours'], 2, ',', ' ') }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['cost'], 2, ',', ' ') }} €</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- Kulud --}}
    <section class="flex flex-col gap-3 mt-8">
        <h2 class="text-xl font-bold">Muud kulud (materjalid ja teenused)</h2>

        <div class="bg-white border border-gray-300 rounded overflow-x-auto">
            <table class="w-full min-w-120">
                <thead class="bg-gray-200 text-left">
                    <tr>
                        <th class="px-4 py-3">Kuupäev</th>
                        <th class="px-4 py-3">Kulurida</th>
                        <th class="px-4 py-3 text-right">Summa</th>
                        <th class="px-4 py-3 w-32"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($project->expenses->sortByDesc('date') as $expense)
                        <tr class="border-t border-gray-200">
                            <td class="px-4 py-3">{{ $expense->date->format('d.m.Y') }}</td>
                            <td class="px-4 py-3">{{ $expense->description }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($expense->amount, 2, ',', ' ') }} €</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('expenses.edit', $expense) }}" class="underline text-sm">Muuda</a>

                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}"
                                        onsubmit="return confirm('Kas kustutada see kulurida?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-700 hover:text-red-900 underline text-sm">Kustuta</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-gray-600">Kulusid pole veel lisatud.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-400 font-semibold">
                        <td colspan="2" class="px-4 py-3">Kokku</td>
                        <td class="px-4 py-3 text-right">{{ number_format($project->expensesTotal(), 2, ',', ' ') }} €
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <form method="POST" action="{{ route('expenses.store', $project) }}"
            class="bg-white border border-gray-300 rounded p-4 flex flex-wrap items-start gap-4">
            @csrf

            <div class="flex flex-col gap-1">
                <label for="expense_date" class="font-semibold">Kuupäev</label>
                <input type="date" id="expense_date" name="expense_date"
                    value="{{ old('expense_date', now()->format('Y-m-d')) }}"
                    class="border border-gray-400 rounded px-3 py-2">
                @error('expense_date')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1 grow">
                <label for="expense_description" class="font-semibold">Kulurida</label>
                <input type="text" id="expense_description" name="expense_description"
                    value="{{ old('expense_description') }}" class="border border-gray-400 rounded px-3 py-2">
                @error('expense_description')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="amount" class="font-semibold">Summa (€)</label>
                <input type="text" inputmode="decimal" id="amount" name="amount" value="{{ old('amount') }}"
                    class="border border-gray-400 rounded px-3 py-2 w-32">
                @error('amount')
                    <p class="text-red-700 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="mt-7 px-6 py-2 rounded bg-gray-900 hover:bg-gray-700 text-white font-semibold">Lisa kulu</button>
        </form>
    </section>
@endsection
