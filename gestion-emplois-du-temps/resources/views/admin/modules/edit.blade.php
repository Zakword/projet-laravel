@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Modifier le Module</h1>

    <form action="{{ route('admin.modules.update', $module) }}" method="POST">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Nom du module</label>
                    <input type="text" name="nom" class="form-control" value="{{ $module->nom }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Volume horaire (en heures)</label>
                    <input type="number" name="volume_horaire" min="1" class="form-control" value="{{ $module->volume_horaire }}">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Modifier</button>
        <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection