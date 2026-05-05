@extends('layouts.admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Editar Pantalla: {{ $screen->name }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.screens.update', $screen) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nom de la Pantalla</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $screen->name) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ubicació (Opcional)</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $screen->location) }}">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Prioritat de Contingut</label>
                <select name="content_order" class="form-select">
                    <option value="web_first" {{ old('content_order', $screen->content_order) == 'web_first' ? 'selected' : '' }}>Mostrar Notícies Web primer, després Diapositives manuals</option>
                    <option value="manual_first" {{ old('content_order', $screen->content_order) == 'manual_first' ? 'selected' : '' }}>Mostrar Diapositives manuals primer, després Notícies Web</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Assignar Diapositives Manuals</label>
                <div class="row">
                    @foreach($slides as $slide)
                    <div class="col-md-4 mb-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="slides[]" value="{{ $slide->id }}" id="slide_{{ $slide->id }}" {{ $screen->slides->contains($slide->id) ? 'checked' : '' }}>
                            <label class="form-check-label" for="slide_{{ $slide->id }}">
                                {{ $slide->title }} 
                                @if($slide->is_pinned) <span class="badge bg-warning"><i class="bi bi-pin-fill"></i> Fixada</span> @endif
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.screens.index') }}" class="btn btn-secondary">Cancel·lar</a>
                <button type="submit" class="btn btn-primary">Actualitzar Pantalla</button>
            </div>
        </form>
    </div>
</div>
@endsection
