<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index() {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    public function create() {
        return view('subjects.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'teacher' => 'nullable|string|max:255',
        ]);

        Subject::create($validated);

        return redirect()->route('subjects.index')->with('success', 'Materia creada exitosamente.');
    }

    public function show(Subject $subject) {
        // Laravel automáticamente carga la materia. Solo la mandamos a la vista.
        return view('subjects.show', compact('subject'));
    }
}
