@extends('layouts.app')
@section('titre', 'Paramètres')
@section('contenu')
<h1 class="h3 mb-3">Paramètres des règles de prêt</h1>
<form method="POST" action="{{ route('admin.parametres.update') }}" class="card card-body shadow-sm" novalidate data-valider>
    @csrf @method('PUT')
    <div class="row g-3">
    @foreach ($definitions as $cle => [$defaut, $min, $max, $libelle, $regle])
        <div class="col-md-6">
            <label for="{{ $cle }}" class="form-label">{{ $libelle }} <span class="badge text-bg-light">{{ $regle }}</span></label>
            <input type="number" id="{{ $cle }}" name="{{ $cle }}" class="form-control @error($cle) is-invalid @enderror"
                   value="{{ old($cle, $valeurs[$cle]) }}" min="{{ $min }}" max="{{ $max }}" step="1" required>
            <div class="form-text">Entier entre {{ $min }} et {{ $max }} (défaut : {{ $defaut }}).</div>
            <div class="invalid-feedback">@error($cle){{ $message }}@else Entier entre {{ $min }} et {{ $max }}.@enderror</div>
        </div>
    @endforeach
    </div>
    <p class="small text-muted mt-3 mb-2">La durée de prêt (RM3) se règle par catégorie, dans <a href="{{ route('gestion.categories.index') }}">Catégories</a>.</p>
    <div><button class="btn btn-primary">Enregistrer</button></div>
</form>
@endsection
