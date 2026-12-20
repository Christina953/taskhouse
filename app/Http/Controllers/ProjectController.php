<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Worker;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $activeProjects = Project::where('status', 'active')
            ->orderByDesc('start_date')
            ->get();

        $finishedProjects = Project::where('status', 'finished')
            ->orderByDesc('end_date')
            ->get();

        return view('projects.index', [
            'activeProjects' => $activeProjects,
            'finishedProjects' => $finishedProjects,
        ]);
    }

    public function create()
    {
        return view('projects.create');
    }

    public function show(Project $project)
    {
        $project->load(['workEntries.worker', 'expenses']);

        return view('projects.show', [
            'project' => $project,
            'workers' => Worker::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'budget' => str_replace([' ', ','], ['', '.'], $request->input('budget')),
        ]);

        $validated = $request->validate($this->rules(), $this->messages());

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Objekt lisatud.');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', ['project' => $project]);
    }

    public function update(Request $request, Project $project)
    {
        $request->merge([
            'budget' => str_replace([' ', ','], ['', '.'], $request->input('budget')),
        ]);
        $rules = $this->rules();

        if ($project->status === 'finished') {
            $rules['end_date'] = 'required|date|before_or_equal:today';

            if ($request->filled('start_date')) {
                $rules['end_date'] .= '|after_or_equal:start_date';
            }
        }

        $validated = $request->validate($rules, $this->messages());
        $project->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Objekti andmed muudetud.');
    }

    public function finish(Project $project)
    {
        if ($project->start_date && $project->start_date->isFuture()) {
            return redirect()->route('projects.show', $project)
                ->with('error', 'Objekti ei saa lõpetada enne selle alguse kuupäeva (' . $project->start_date->format('d.m.Y') . ').');
        }

        $project->update(['status' => 'finished', 'end_date' => now()]);

        return redirect()->route('projects.show', $project)->with('success', 'Objekt lõpetatud.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Objekt kustutatud.');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:45',
            'client_name' => 'required|string|max:45',
            'description' => 'nullable|string',
            'budget' => 'required|numeric|min:0|max:99999999.99',
            'start_date' => 'nullable|date',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Sisesta objekti nimetus.',
            'name.max' => 'Nimetus on liiga pikk (lubatud kuni 45 tähemärki).',
            'client_name.required' => 'Sisesta tellija nimi.',
            'client_name.max' => 'Tellija nimi on liiga pikk (lubatud kuni 45 tähemärki).',
            'budget.required' => 'Sisesta kogu maksumus.',
            'budget.numeric' => 'Maksumus peab olema number, nt 12000 või 12 000,50.',
            'budget.min' => 'Maksumus ei saa olla negatiivne.',
            'budget.max' => 'Maksumus on liiga suur.',
            'start_date.date' => 'Alguse kuupäev ei ole korrektne.',
            'end_date.required' => 'Sisesta lõpetamise kuupäev.',
            'end_date.before_or_equal' => 'Lõpetamise kuupäev ei saa olla tulevikus.',
            'end_date.after_or_equal' => 'Lõpetamise kuupäev ei saa olla enne alguse kuupäeva.',
        ];
    }
}
