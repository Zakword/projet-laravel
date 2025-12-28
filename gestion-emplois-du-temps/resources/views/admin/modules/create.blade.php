@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Ajouter un Module</h1>

    <form action="{{ route('admin.modules.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Nom du module</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                    @error('nom') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Volume horaire (en heures)</label>
                    <input type="number" name="volume_horaire" min="1" class="form-control @error('volume_horaire') is-invalid @enderror" value="{{ old('volume_horaire') }}">
                    @error('volume_horaire') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection