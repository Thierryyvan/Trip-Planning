@extends('layouts.main')

@section('content')
    <h1>Liste des hébergements</h1><br>

    @if (session('status'))
        <div class="notification is-success">
            {{ session('status') }}
        </div>
    @endif

    <a href="/admin/accommodations/create" class="button is-primary mb-4">Nouvel hébergement</a>

    <table class="table is-fullwidth is-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Nuits</th>
                <th>Prix/nuit</th>
                <th>Capacité</th>
                <th>Destination</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($accommodations as $accommodation)
                <tr>
                    <td>{{ $accommodation->title }}</td>
                    <td>{{ $accommodation->nights }}</td>
                    <td>{{ $accommodation->price_per_night }} €</td>
                    <td>{{ $accommodation->capacity }}</td>
                    <td>{{ $accommodation->destination->name }}</td>
                    <td>
                        <a href="/admin/accommodations/{{ $accommodation->id }}/edit" class="button is-small is-warning">Modifier</a>
                        <form method="POST" action="/admin/accommodations/{{ $accommodation->id }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button is-small is-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection