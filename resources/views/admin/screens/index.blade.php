@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestió de Pantalles</h2>
    <a href="{{ route('admin.screens.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nova Pantalla</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Ubicació</th>
                    <th>Estat</th>
                    <th>Ordre Contingut</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($screens as $screen)
                <tr>
                    <td>{{ $screen->id }}</td>
                    <td>{{ $screen->name }}</td>
                    <td>{{ $screen->location }}</td>
                    <td>
                        @if($screen->is_blocked)
                            <span class="badge bg-danger">Bloquejada</span>
                        @else
                            <span class="badge bg-success">Activa</span>
                        @endif
                    </td>
                    <td>
                        {{ $screen->content_order == 'web_first' ? 'Notícies Web primer' : 'Manuals primer' }}
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('display.show', $screen) }}" target="_blank" class="btn btn-info text-white" title="Veure Reproductor">
                                <i class="bi bi-display"></i>
                            </a>
                            <a href="{{ route('admin.screens.edit', $screen) }}" class="btn btn-warning" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.screens.toggle-block', $screen) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn {{ $screen->is_blocked ? 'btn-success' : 'btn-secondary' }}" title="{{ $screen->is_blocked ? 'Desbloquejar' : 'Bloquejar' }}">
                                    <i class="bi {{ $screen->is_blocked ? 'bi-unlock' : 'bi-lock' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.screens.destroy', $screen) }}" method="POST" class="d-inline" onsubmit="return confirm('Segur que vols eliminar aquesta pantalla?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No hi ha pantalles registrades.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
