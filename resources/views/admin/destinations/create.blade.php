@extends('layouts.main')

@section('content')
    <h1>Création de destination</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/destinations">
        @csrf

        <div class="field">
            <label class="label">Voyage</label>
            <div class="control">
                <div class="select">
                    <select name="trip_id">
                        @foreach ($trips as $trip)
                            <option value="{{ $trip->id }}">{{ $trip->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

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
                <button type="submit" class="button is-primary">Créer la destination</button>
            </div>
        </div>
    </form>
@endsection