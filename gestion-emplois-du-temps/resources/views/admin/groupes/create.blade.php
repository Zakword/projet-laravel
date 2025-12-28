@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Ajouter un Groupe</h1>

    <form action="{{ route('admin.groupes.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label>Nom du groupe</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
            @error('nom') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="{{ route('admin.groupes.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection