@extends('layouts.main')

@section('content')
    <h1>Création de transport</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/transports">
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
            <label class="label">Type</label>
            <div class="control">
                <div class="select">
                    <select name="type">
                        <option value="avion">Avion</option>
                        <option value="train">Train</option>
                        <option value="voiture">Voiture</option>
                        <option value="bus">Bus</option>
                        <option value="bateau">Bateau</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="label">Tarification</label>
            <div class="control">
                <div class="select">
                    <select name="pricing_type">
                        <option value="per_person">Par personne</option>
                        <option value="fixed">Forfait</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="label">Prix</label>
            <div class="control">
                <input type="number" step="0.01" class="input" name="price">
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Créer le transport</button>
            </div>
        </div>
    </form>
@endsection