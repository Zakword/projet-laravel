@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter un Professeur</h1>

    <form action="{{ route('admin.professeurs.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="{{ route('admin.professeurs.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection