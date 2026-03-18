@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Mis Materias</h2>
        <a href="{{ route('subjects.create') }}" class="btn btn-primary">+ Nueva Materia</a>
    </div>

    <div class="row">
        {{-- Ciclo para mostrar cada materia --}}
        @forelse($subjects as $subject)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $subject->name }}</h5>
                        <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-outline-info mt-auto">Ver Calificaciones</a>
                    </div>
                </div>
            </div>
        @empty
            {{-- Mensaje si la base de datos está vacía --}}
            <div class="col-12">
                <div class="alert alert-warning">Aún no tienes materias registradas. Haz clic en "Nueva Materia" para comenzar.</div>
            </div>
        @endforelse
    </div>
@endsection