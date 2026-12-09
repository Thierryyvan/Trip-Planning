@extends('layouts.main')

@section('content')
    <h1>Liste des activités</h1><br>

    @if (session('status'))
        <div class="notification is-success">
            {{ session('status') }}
        </div>
    @endif

    <a href="/admin/activities/create" class="button is-primary mb-4">Nouvelle activité</a>

    <table class="table is-fullwidth is-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Jour</th>
                <th>Durée (min)</th>
                <th>Prix/personne</th>
                <th>Destination</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($activities as $activity)
                <tr>
                    <td>{{ $activity->title }}</td>
                    <td>{{ $activity->day }}</td>
                    <td>{{ $activity->duration_minutes ?? '-' }}</td>
                    <td>{{ $activity->price_per_person }} €</td>
                    <td>{{ $activity->destination->name }}</td>
                    <td>
                        <a href="/admin/activities/{{ $activity->id }}/edit" class="button is-small is-warning">Modifier</a>
                        <form method="POST" action="/admin/activities/{{ $activity->id }}" style="display:inline">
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