<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\WorkEntry;
use App\Models\Worker;
use Illuminate\Http\Request;

class WorkEntryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->merge([
            'hours' => str_replace(',', '.', $request->input('hours')),
        ]);

        $validated = $request->validate([
            'date' => 'required|date',
            'worker_id' => 'required|exists:workers,id',
            'hours' => 'required|numeric|gt:0|max:24',
            'description' => 'nullable|string',
        ], [
            'date.required' => 'Sisesta kuupäev.',
            'worker_id.required' => 'Vali töömees.',
            'worker_id.exists' => 'Valitud töömeest ei ole olemas.',
            'hours.required' => 'Sisesta tunnid.',
            'hours.numeric' => 'Tunnid peavad olema number, nt 8 või 7,5.',
            'hours.gt' => 'Tunnid peavad olema suuremad kui 0.',
            'hours.max' => 'Ühel päeval saab olla kuni 24 tundi.',
        ]);

        $worker = Worker::find($validated['worker_id']);

        $project->workEntries()->create([
            ...$validated,
            'hourly_rate' => $worker->hourly_rate,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Tehtud töö lisatud.');
    }

    public function destroy(WorkEntry $workEntry)
    {
        $project = $workEntry->project;
        $workEntry->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Töö kustutatud.');
    }
}
