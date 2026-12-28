@extends('layouts.app')

@section('contenu')
    <h1>Ajouter un exemplaire</h1>

    <form class="carte" method="POST" action="/exemplaires">
        @csrf

        <label for="code">Code</label>
        <input class="form-control mb-3" type="text" id="code" name="code" value="{{ old('code') }}" required>

        <label for="livre_id">Livre</label>
        <select class="form-control mb-3" id="livre_id" name="livre_id" required>
            <option value="">-- Choisir un livre --</option>
            @foreach($livres as $livre)
                <option value="{{ $livre->id }}">{{ $livre->titre }}</option>
            @endforeach
        </select>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
