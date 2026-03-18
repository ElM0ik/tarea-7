<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function create(Subject $subject) {
        return view('activities.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject) {
        $request->validate([
            'type' => 'required',
            'grade' => 'required|numeric',
            'activity_date' => 'required|date',
        ]);

        // Creamos la actividad ligada a la materia automáticamente
        $subject->activities()->create($request->all());

        return redirect()->route('subjects.show', $subject->id);
    }

    public function edit(Grade $grade) {
        $subject = $grade->subject;
        return view('activities.edit', compact('grade', 'subject'));
    }

    public function update(Request $request, Grade $grade) {
        $request->validate([
            'type' => 'required',
            'grade' => 'required|numeric',
            'activity_date' => 'required|date',
        ]);

        $grade->update($request->all());

        return redirect()->route('subjects.show', $grade->subject_id)->with('success', 'Actividad actualizada correctamente.');
    }

    public function destroy(Grade $grade) {
        $subject_id = $grade->subject_id;
        $grade->delete();
        return redirect()->route('subjects.show', $subject_id)->with('success', 'Actividad eliminada correctamente.');
    }
}
