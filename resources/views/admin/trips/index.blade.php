@extends('layouts.main')

@section('content')
    <div class="mb-4">
        <a href="/admin/trips/create" class="button is-primary">+ Créer un voyage</a>
    </div>

    <table class="table is-fullwidth is-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Personnes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($trips as $trip)
                <tr>
                    <td>{{ $trip->title }}</td>
                    <td>{{ $trip->starts_at }}</td>
                    <td>{{ $trip->ends_at }}</td>
                    <td>{{ $trip->people_count }}</td>
                    <td>
                        <a href="/admin/trips/{{ $trip->id }}" class="button is-small is-info">Voir</a>
                        <a href="/admin/trips/{{ $trip->id }}/edit" class="button is-small is-warning">Modifier</a>
                        <form method="POST" action="/admin/trips/{{ $trip->id }}" style="display: inline">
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