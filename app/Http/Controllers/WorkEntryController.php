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
            'hours' => str_replace([' ', ','], ['', '.'], $request->input('hours')),
        ]);

        $validated = $request->validate($this->rules(), $this->messages());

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

    public function edit(WorkEntry $workEntry)
    {
        return view('work-entries.edit', [
            'workEntry' => $workEntry,
            'workers' => Worker::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, WorkEntry $workEntry)
    {
        $request->merge([
            'hours' => str_replace([' ', ','], ['', '.'], $request->input('hours')),
        ]);

        $validated = $request->validate($this->rules(), $this->messages());

        if ($validated['worker_id'] != $workEntry->worker_id || $request->boolean('update_rate')) {
            $validated['hourly_rate'] = Worker::find($validated['worker_id'])->hourly_rate;
        }

        $workEntry->update($validated);

        return redirect()->route('projects.show', $workEntry->project)->with('success', 'Tehtud töö muudetud.');
    }

    private function rules(): array
    {
        return [
            'date' => 'required|date',
            'worker_id' => 'required|exists:workers,id',
            'hours' => 'required|numeric|gt:0|max:24',
            'description' => 'nullable|string|max:255',
        ];
    }

    private function messages(): array
    {
        return [
            'date.required' => 'Sisesta kuupäev.',
            'worker_id.required' => 'Vali töömees.',
            'worker_id.exists' => 'Valitud töömeest ei leitud.',
            'hours.required' => 'Sisesta tunnid.',
            'hours.numeric' => 'Tunnid peavad olema number, nt 8 või 7,5.',
            'hours.gt' => 'Tunnid peavad olema suuremad kui 0.',
            'hours.max' => 'Ühel päeval saab olla kuni 24 tundi.',
            'description.max' => 'Kirjeldus on liiga pikk.',
        ];
    }
}
