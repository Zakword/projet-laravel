@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Modifier le Groupe</h1>

    <form action="{{ route('admin.groupes.update', $groupe) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group mb-3">
            <label>Nom du groupe</label>
            <input type="text" name="nom" class="form-control" value="{{ $groupe->nom }}" required>
        </div>

        <button type="submit" class="btn btn-success">Modifier</button>
        <a href="{{ route('admin.groupes.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection