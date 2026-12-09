@extends('layouts.main')

@section('content')
    <h1 class="title">Ajouter un transport</h1>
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
        <form method="POST" action="/my-trips/{{ $trip->id }}/transports">
            @csrf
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
                    <button type="submit" class="button is-primary">Ajouter</button>
                    <a href="/my-trips/{{ $trip->id }}" class="button is-light ml-2">Annuler</a>
                </div>
            </div>
        </form>
    </div>
@endsection