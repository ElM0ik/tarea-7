@extends('layout')

@section('content')
    <div class="mb-4">
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary btn-sm">← Volver</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="card-title">{{ $subject->name }}</h2>
            @if($subject->teacher)
                <p class="text-muted mb-0">
                    <strong>Profesor:</strong> {{ $subject->teacher }}
                </p>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Actividades y Calificaciones</h4>
        <a href="{{ route('activities.create', $subject->id) }}" class="btn btn-primary btn-sm">+ Nueva Actividad</a>
    </div>

    @if($subject->activities->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tipo</th>
                        <th>Calificación</th>
                        <th>Fecha</th>
                        <th>Notas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subject->activities as $activity)
                        <tr>
                            <td>
                                <span class="badge bg-info">{{ $activity->type }}</span>
                            </td>
                            <td>
                                <strong>{{ $activity->grade }}</strong>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($activity->activity_date)->format('d/m/Y') }}
                            </td>
                            <td>
                                {{ $activity->notes ?? '-' }}
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('activities.edit', $activity->id) }}" class="btn btn-outline-warning">Editar</a>
                                    <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta actividad?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">
            <p class="mb-0">No hay actividades registradas para esta materia. 
                <a href="{{ route('activities.create', $subject->id) }}">Haz clic aquí para agregar una.</a>
            </p>
        </div>
    @endif
@endsection
