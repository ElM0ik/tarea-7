@extends('layout')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="mb-3">
                    <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-secondary btn-sm">← Volver</a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Editar Actividad - {{ $subject->name }}</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('activities.update', $grade->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="type" class="form-label">Tipo de Actividad *</label>
                                <input 
                                    type="text" 
                                    class="form-control @error('type') is-invalid @enderror" 
                                    id="type" 
                                    name="type" 
                                    value="{{ old('type', $grade->type) }}"
                                    placeholder="Ej: Examen, Tarea, Proyecto" 
                                    required>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="grade" class="form-label">Calificación *</label>
                                <input 
                                    type="number" 
                                    step="0.01"
                                    class="form-control @error('grade') is-invalid @enderror" 
                                    id="grade" 
                                    name="grade" 
                                    value="{{ old('grade', $grade->grade) }}"
                                    placeholder="Ej: 9.5" 
                                    required>
                                @error('grade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="activity_date" class="form-label">Fecha *</label>
                                <input 
                                    type="date" 
                                    class="form-control @error('activity_date') is-invalid @enderror" 
                                    id="activity_date" 
                                    name="activity_date" 
                                    value="{{ old('activity_date', $grade->activity_date->format('Y-m-d')) }}"
                                    required>
                                @error('activity_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Notas (Opcional)</label>
                                <textarea 
                                    class="form-control @error('notes') is-invalid @enderror" 
                                    id="notes" 
                                    name="notes" 
                                    rows="3"
                                    placeholder="Ej: Buena presentación, faltó ejercicio 5">{{ old('notes', $grade->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Actualizar Actividad</button>
                                <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
