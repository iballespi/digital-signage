@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestió de Diapositives (Manuals)</h2>
    <a href="{{ route('admin.slides.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nova Diapositiva</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ordre</th>
                    <th>Imatge</th>
                    <th>Títol</th>
                    <th>Estat</th>
                    <th>Fixada</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slides as $slide)
                <tr>
                    <td>{{ $slide->order }}</td>
                    <td>
                        @if($slide->image_path)
                            <img src="{{ asset('storage/' . $slide->image_path) }}" alt="Imatge" style="height: 40px; border-radius: 4px;">
                        @else
                            <span class="text-muted">Sense imatge</span>
                        @endif
                    </td>
                    <td>{{ $slide->title }}</td>
                    <td>
                        @if($slide->is_active)
                            <span class="badge bg-success">Activa</span>
                        @else
                            <span class="badge bg-secondary">Inactiva</span>
                        @endif
                    </td>
                    <td>
                        @if($slide->is_pinned)
                            <span class="badge bg-warning text-dark"><i class="bi bi-pin-fill"></i> Fixada</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <form action="{{ route('admin.slides.toggle-pin', $slide) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn {{ $slide->is_pinned ? 'btn-warning' : 'btn-outline-warning' }}" title="Fixar/Desfixar">
                                    <i class="bi bi-pin-angle"></i>
                                </button>
                            </form>
                            <a href="{{ route('admin.slides.edit', $slide) }}" class="btn btn-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" class="d-inline" onsubmit="return confirm('Segur que vols eliminar aquesta diapositiva?');">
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
                    <td colspan="6" class="text-center py-4 text-muted">No hi ha diapositives manuals.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
