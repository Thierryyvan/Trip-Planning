@extends('layouts.main')

@section('content')
    <h1>Liste des destinations</h1><br>

    @if (session('status'))
        <div class="notification is-success">{{ session('status') }}</div>
    @endif

    <a href="/admin/destinations/create" class="button is-primary mb-4">Nouvelle destination</a>

    <table class="table is-fullwidth is-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Voyage</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($destinations as $destination)
                <tr>
                    <td>{{ $destination->name }}</td>
                    <td>{{ $destination->starts_at }}</td>
                    <td>{{ $destination->ends_at }}</td>
                    <td>{{ $destination->trip->title }}</td>
                    <td>
                        <a href="/admin/destinations/{{ $destination->id }}/edit" class="button is-small is-warning">Modifier</a>
                        <form method="POST" action="/admin/destinations/{{ $destination->id }}" style="display:inline">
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