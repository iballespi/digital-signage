@extends('layouts.admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Nova Diapositiva</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Títol</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Contingut (Text)</label>
                <textarea name="content" class="form-control" rows="4">{{ old('content') }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Imatge (Opcional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ordre de reproducció</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
                    <div class="form-text">Més baix es mostrarà abans.</div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                    <label class="form-check-label" for="is_active">Activa (Es mostrarà a les pantalles on s'assigni)</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned">
                    <label class="form-check-label" for="is_pinned">Fixar aquesta diapositiva (Ocultarà la resta quan s'assigni a una pantalla)</label>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.slides.index') }}" class="btn btn-secondary">Cancel·lar</a>
                <button type="submit" class="btn btn-primary">Guardar Diapositiva</button>
            </div>
        </form>
    </div>
</div>
@endsection
