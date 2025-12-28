@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tableau de bord Administrateur</h1>
    <div class="row mt-4">
        <div class="col"><a href="{{ route('admin.seances.index') }}" class="btn btn-primary">Gérer les séances</a></div>
        <!-- Ajoute d'autres liens -->
         <div class="row mt-4">
    <div class="col-md-3"><a href="{{ route('admin.professeurs.index') }}" class="btn btn-info btn-block">Professeurs</a></div>
    <div class="col-md-3"><a href="{{ route('admin.groupes.index') }}" class="btn btn-info btn-block">Groupes</a></div>
    <div class="col-md-3"><a href="{{ route('admin.salles.index') }}" class="btn btn-info btn-block">Salles</a></div>
    <div class="col-md-3"><a href="{{ route('admin.modules.index') }}" class="btn btn-info btn-block">Modules</a></div>
</div>
<div class="row mt-3">
    <div class="col-md-12"><a href="{{ route('admin.seances.index') }}" class="btn btn-primary btn-lg btn-block">Gérer les Séances</a></div>
</div>
    </div>
</div>
@endsection