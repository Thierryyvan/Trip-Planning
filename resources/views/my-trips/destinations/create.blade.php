@extends('layouts.main')

@section('content')
    <h1 class="title">Ajouter une destination</h1>
    <p class="subtitle has-text-grey">Voyage : {{ $trip->title }}</p>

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
        <form method="POST" action="/my-trips/{{ $trip->id }}/destinations">
            @csrf
            <div class="field">
                <label class="label">Nom</label>
                <div class="control">
                    <input type="text" class="input" name="name">
                </div>
            </div>
            <div class="field">
                <label class="label">Date de début</label>
                <div class="control">
                    <input type="date" class="input" name="starts_at">
                </div>
            </div>
            <div class="field">
                <label class="label">Date de fin</label>
                <div class="control">
                    <input type="date" class="input" name="ends_at">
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