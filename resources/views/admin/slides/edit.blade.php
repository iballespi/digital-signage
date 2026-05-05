@extends('layouts.admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Editar Diapositiva</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.slides.update', $slide) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Títol</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title', $slide->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Contingut (Text)</label>
                <textarea name="content" class="form-control" rows="4">{{ old('content', $slide->content) }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Imatge (Opcional)</label>
                    @if($slide->image_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $slide->image_path) }}" alt="Imatge actual" style="max-height: 100px; border-radius: 5px;">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <div class="form-text">Deixa-ho en blanc per mantenir la imatge actual.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ordre de reproducció</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order', $slide->order) }}">
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $slide->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Activa</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned" {{ $slide->is_pinned ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_pinned">Fixar aquesta diapositiva</label>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.slides.index') }}" class="btn btn-secondary">Cancel·lar</a>
                <button type="submit" class="btn btn-primary">Actualitzar Diapositiva</button>
            </div>
        </form>
    </div>
</div>
@endsection
