@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Gestion des Modules</h1>

    <a href="{{ route('admin.modules.create') }}" class="btn btn-success mb-3">Ajouter un module</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Nom du module</th>
                <th>Volume horaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($modules as $module)
                <tr>
                    <td>{{ $module->nom }}</td>
                    <td>{{ $module->volume_horaire ?? 'Non spécifié' }} h</td>
                    <td>
                        <a href="{{ route('admin.modules.edit', $module) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('admin.modules.destroy', $module) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce module ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Aucun module enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection