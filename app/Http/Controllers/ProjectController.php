<?php

namespace App\Http\Controllers;

use App\Models\Project;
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

    public function store(Request $request)
    {
        $request->merge([
            'budget' => str_replace([' ', ','], ['', '.'], $request->input('budget')),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'required|numeric|min:0|max:99999999.99',
            'start_date' => 'nullable|date',
        ], [
            'name.required' => 'Sisesta objekti nimetus.',
            'name.max' => 'Nimetus on liiga pikk.',
            'client_name.required' => 'Sisesta tellija nimi.',
            'client_name.max' => 'Tellija nimi on liiga pikk.',
            'budget.required' => 'Sisesta kogu maksumus.',
            'budget.numeric' => 'Maksumus peab olema number, nt 12000 või 12 000,50.',
            'budget.min' => 'Maksumus ei saa olla negatiivne.',
            'budget.max' => 'Maksumus on liiga suur.',
            'start_date.date' => 'Alguse kuupäev ei ole korrektne.',
        ]);

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Objekt lisatud.');
    }
}
