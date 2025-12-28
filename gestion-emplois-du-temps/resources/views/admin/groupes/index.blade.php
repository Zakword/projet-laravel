@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Gestion des Groupes</h1>
    <a href="{{ route('admin.groupes.create') }}" class="btn btn-success mb-3">Ajouter un groupe</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>Nom du groupe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($groupes as $groupe)
                <tr>
                    <td>{{ $groupe->nom }}</td>
                    <td>
                        <a href="{{ route('admin.groupes.edit', $groupe) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('admin.groupes.destroy', $groupe) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">Aucun groupe.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection