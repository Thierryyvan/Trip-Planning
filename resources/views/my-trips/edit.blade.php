@extends('layouts.main')

@section('content')
    <h1 class="title">Modifier mon voyage</h1>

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
        <form method="POST" action="/my-trips/{{ $trip->id }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label class="label">Titre</label>
                <div class="control">
                    <input type="text" class="input" name="title" value="{{ $trip->title }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Description</label>
                <div class="control">
                    <textarea class="textarea" name="description">{{ $trip->description }}</textarea>
                </div>
            </div>
            <div class="field">
                <label class="label">Date de début</label>
                <div class="control">
                    <input type="date" class="input" name="starts_at" value="{{ $trip->starts_at }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Date de fin</label>
                <div class="control">
                    <input type="date" class="input" name="ends_at" value="{{ $trip->ends_at }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Nombre de personnes</label>
                <div class="control">
                    <input type="number" class="input" name="people_count" value="{{ $trip->people_count }}">
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button is-primary">Modifier le voyage</button>
                </div>
            </div>
        </form>
    </div>

    <a href="/my-trips" class="button is-light mt-3">← Retour</a>
@endsection