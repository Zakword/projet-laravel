@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Gestion des Salles</h1>

    <a href="{{ route('admin.salles.create') }}" class="btn btn-success mb-3">Ajouter une salle</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Nom</th>
                <th>Capacité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($salles as $salle)
                <tr>
                    <td>{{ $salle->nom }}</td>
                    <td>{{ $salle->capacite ?? 'Non spécifiée' }}</td>
                    <td>
                        <a href="{{ route('admin.salles.edit', $salle) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('admin.salles.destroy', $salle) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette salle ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Aucune salle enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection