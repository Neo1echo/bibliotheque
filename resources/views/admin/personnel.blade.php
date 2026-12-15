@extends('layouts.app')
@section('titre', 'Comptes du personnel')
@section('contenu')
<h1 class="h3 mb-3">Comptes du personnel</h1>
<form method="POST" action="{{ route('admin.personnel.store') }}" class="card card-body shadow-sm mb-3" novalidate data-valider>
    @csrf
    <h2 class="h6">Nouveau compte</h2>
    <div class="row g-2">
        <div class="col-md-4"><label class="form-label small" for="nom">Nom</label><input id="nom" name="nom" class="form-control" required maxlength="100" value="{{ old('nom') }}"><div class="invalid-feedback">Obligatoire.</div></div>
        <div class="col-md-4"><label class="form-label small" for="email">E-mail</label><input id="email" name="email" type="email" class="form-control" required maxlength="150" value="{{ old('email') }}"><div class="invalid-feedback">E-mail invalide.</div></div>
        <div class="col-md-2"><label class="form-label small" for="role">Rôle</label>
            <select id="role" name="role" class="form-select"><option value="bibliothecaire">Bibliothécaire</option><option value="administrateur">Administrateur</option></select></div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Créer</button></div>
    </div>
</form>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>État</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
    @foreach ($comptes as $u)
        <tr>
            <td>{{ $u->nom }} @if ($u->id === auth('personnel')->id())<span class="badge text-bg-info">vous</span>@endif</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->estAdministrateur() ? 'Administrateur' : 'Bibliothécaire' }}</td>
            <td>@include('partials.badge-statut', ['s' => $u->actif ? 'actif' : 'desactive']) @if ($u->doit_changer_mdp)<span class="badge text-bg-light">mot de passe provisoire</span>@endif</td>
            <td class="text-end text-nowrap">
                <form method="POST" action="{{ route('admin.personnel.mdp', $u) }}" class="d-inline" data-confirm="Générer un mot de passe provisoire pour {{ $u->nom }} ?">@csrf
                    <button class="btn btn-sm btn-outline-secondary">Mot de passe provisoire</button></form>
                @if ($u->actif)
                    <form method="POST" action="{{ route('admin.personnel.desactiver', $u) }}" class="d-inline" data-confirm="Désactiver ce compte ?">@csrf
                        <button class="btn btn-sm btn-outline-danger" @disabled($u->id === auth('personnel')->id())>Désactiver</button></form>
                @else
                    <form method="POST" action="{{ route('admin.personnel.reactiver', $u) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-success">Réactiver</button></form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
