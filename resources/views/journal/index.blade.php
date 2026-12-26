@extends('layouts.app')

@section('contenu')
    <h1>Journal d'activité</h1>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Action</th>
                <th>Date</th>
            </tr>
            @foreach($journal as $ligne)
                <tr>
                    <td>{{ $ligne->id }}</td>
                    <td>{{ $ligne->action }}</td>
                    <td>{{ $ligne->created_at }}</td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
