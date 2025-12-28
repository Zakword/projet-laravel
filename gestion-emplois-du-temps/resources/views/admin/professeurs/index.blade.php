@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Gestion des Professeurs</h1>

    <a href="{{ route('admin.professeurs.create') }}" class="btn btn-primary mb-3">Ajouter un professeur</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($professeurs as $professeur)
                <tr>
                    <td>{{ $professeur->nom }}</td>
                    <td>{{ $professeur->prenom }}</td>
                    <td>{{ $professeur->email }}</td>
                    <td>
                        <a href="{{ route('admin.professeurs.edit', $professeur) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('admin.professeurs.destroy', $professeur) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection