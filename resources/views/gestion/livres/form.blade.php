@extends('layouts.app')
@section('titre', $livre->exists ? 'Modifier un ouvrage' : 'Nouvel ouvrage')
@section('contenu')
<h1 class="h3 mb-3">{{ $livre->exists ? 'Modifier « '.$livre->titre.' »' : 'Nouvel ouvrage' }}</h1>
<form method="POST" action="{{ $livre->exists ? route('gestion.livres.update', $livre) : route('gestion.livres.store') }}" class="card card-body shadow-sm" novalidate data-valider>
    @csrf
    @if ($livre->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-8">
            <label for="titre" class="form-label">Titre <span class="text-danger" aria-hidden="true">*</span></label>
            <input id="titre" name="titre" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre', $livre->titre) }}" required maxlength="255">
            <div class="invalid-feedback">@error('titre'){{ $message }}@else Le titre est obligatoire.@enderror</div>
        </div>
        <div class="col-md-4">
            <label for="cote" class="form-label">Cote <span class="text-danger" aria-hidden="true">*</span></label>
            <input id="cote" name="cote" class="form-control @error('cote') is-invalid @enderror" value="{{ old('cote', $livre->cote) }}" required maxlength="30">
            <div class="invalid-feedback">@error('cote'){{ $message }}@else La cote est obligatoire.@enderror</div>
        </div>
        <div class="col-md-4">
            <label for="isbn" class="form-label">ISBN</label>
            <input id="isbn" name="isbn" class="form-control @error('isbn') is-invalid @enderror" value="{{ old('isbn', $livre->isbn) }}" maxlength="20" pattern="[0-9Xx\- ]{10,17}" data-isbn>
            <div class="invalid-feedback">@error('isbn'){{ $message }}@else ISBN-10 ou ISBN-13 invalide.@enderror</div>
        </div>
        <div class="col-md-5">
            <label for="editeur" class="form-label">Éditeur</label>
            <input id="editeur" name="editeur" class="form-control" value="{{ old('editeur', $livre->editeur) }}" maxlength="150">
        </div>
        <div class="col-md-3">
            <label for="annee" class="form-label">Année</label>
            <input id="annee" name="annee" type="number" class="form-control @error('annee') is-invalid @enderror" value="{{ old('annee', $livre->annee) }}" min="1450" max="{{ date('Y') + 1 }}">
            <div class="invalid-feedback">@error('annee'){{ $message }}@else Année invalide.@enderror</div>
        </div>
        <div class="col-md-6">
            <label for="categorie_id" class="form-label">Catégorie <span class="text-danger" aria-hidden="true">*</span></label>
            <select id="categorie_id" name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror" required>
                <option value="">Choisir…</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('categorie_id', $livre->categorie_id) == $c->id)>{{ $c->nom }} ({{ $c->duree_pret_jours }} j)</option>
                @endforeach
            </select>
            <div class="invalid-feedback">Choisissez une catégorie.</div>
        </div>
        <div class="col-md-6">
            <label for="auteurs" class="form-label">Auteurs <span class="text-danger" aria-hidden="true">*</span></label>
            @php($choisis = collect(old('auteurs', $livre->exists ? $livre->auteurs->pluck('id')->all() : []))->map(fn ($v) => (int) $v))
            <select id="auteurs" name="auteurs[]" class="form-select @error('auteurs') is-invalid @enderror" multiple size="6" required>
                @foreach ($auteurs as $a)
                    <option value="{{ $a->id }}" @selected($choisis->contains($a->id))>{{ $a->nom }}</option>
                @endforeach
            </select>
            <div class="form-text">Ctrl + clic pour en choisir plusieurs. <a href="{{ route('gestion.auteurs.index') }}">Ajouter un auteur</a></div>
            <div class="invalid-feedback">Choisissez au moins un auteur.</div>
        </div>
    </div>
    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ $livre->exists ? route('gestion.livres.show', $livre) : route('gestion.livres.index') }}">Annuler</a>
    </div>
</form>
@endsection
