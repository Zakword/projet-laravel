@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Ajouter une Salle</h1>

    <form action="{{ route('admin.salles.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Nom de la salle</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                    @error('nom') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Capacité (personnes)</label>
                    <input type="number" name="capacite" min="1" class="form-control @error('capacite') is-invalid @enderror" value="{{ old('capacite') }}">
                    @error('capacite') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="{{ route('admin.salles.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection