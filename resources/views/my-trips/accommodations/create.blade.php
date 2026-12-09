@extends('layouts.main')

@section('content')
    <h1 class="title">Ajouter un hébergement</h1>
    <p class="subtitle has-text-grey">Destination : {{ $destination->name }}</p>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="box">
        <form method="POST" action="/my-trips/{{ $trip->id }}/destinations/{{ $destination->id }}/accommodations">
            @csrf
            <div class="field">
                <label class="label">Titre</label>
                <div class="control">
                    <input type="text" class="input" name="title">
                </div>
            </div>
            <div class="field">
                <label class="label">Nombre de nuits</label>
                <div class="control">
                    <input type="number" class="input" name="nights" min="1">
                </div>
            </div>
            <div class="field">
                <label class="label">Prix par nuit</label>
                <div class="control">
                    <input type="number" step="0.01" class="input" name="price_per_night">
                </div>
            </div>
            <div class="field">
                <label class="label">Capacité (personnes)</label>
                <div class="control">
                    <input type="number" class="input" name="capacity" min="1">
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button is-primary">Ajouter</button>
                    <a href="/my-trips/{{ $trip->id }}" class="button is-light ml-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
@endsection