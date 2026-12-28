@extends('layouts.app')

@section('contenu')
    <h1>La bibliothèque aujourd'hui</h1>
    <a class="btn btn-success mb-4" href="/livres/export">Télécharger les livres (Excel)</a>

    <div class="chiffres row g-0 mb-5">
        <div class="col-6 col-lg-3 p-4"><strong>{{ $nbLivres }}</strong> livres</div>
        <div class="col-6 col-lg-3 p-4"><strong>{{ $nbExemplaires }}</strong> exemplaires</div>
        <div class="col-6 col-lg-3 p-4"><strong>{{ $nbAdherents }}</strong> adhérents</div>
        <div class="col-6 col-lg-3 p-4"><strong>{{ $nbEnCours }}</strong> emprunts en cours</div>
    </div>
    <h2 class="mb-3">Derniers emprunts</h2>

<div class="table-responsive">
    <table class="table">
        <tr>
            <th>Livre</th>
            <th>Adhérent</th>
            <th>Date d'emprunt</th>
            <th>Statut</th>
        </tr>
        @forelse($derniers as $emprunt)
            <tr>
                <td>{{ $emprunt->exemplaire->livre->titre }}</td>
                <td>{{ $emprunt->adherent->prenom }} {{ $emprunt->adherent->nom }}</td>
                <td>{{ $emprunt->date_emprunt }}</td>
                <td>{{ $emprunt->date_retour ? 'Rendu' : 'En cours' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Aucun emprunt pour le moment.</td>
            </tr>
        @endforelse
    </table>
</div>
@endsection