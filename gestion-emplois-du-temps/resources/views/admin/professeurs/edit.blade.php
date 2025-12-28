@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le Professeur</h1>

    <form action="{{ route('admin.professeurs.update', $professeur) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group mb-3">
            <label>Nom</label>
            <input type="text" name="nom" value="{{ $professeur->nom }}" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ $professeur->prenom }}" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $professeur->email }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Modifier</button>
        <a href="{{ route('admin.professeurs.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection