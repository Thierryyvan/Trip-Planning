@extends('layouts.main')

@section('content')
    <h1>Modification d'activité</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/activities/{{ $activity->id }}">
        @method('PUT')
        @csrf

        <div class="field">
            <label class="label">Destination</label>
            <div class="control">
                <div class="select">
                    <select name="destination_id">
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination->id }}" {{ $activity->destination_id == $destination->id ? 'selected' : '' }}>
                                {{ $destination->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="label">Titre</label>
            <div class="control">
                <input type="text" class="input" name="title" value="{{ $activity->title }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Jour</label>
            <div class="control">
                <input type="date" class="input" name="day" value="{{ $activity->day }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Durée (minutes)</label>
            <div class="control">
                <input type="number" class="input" name="duration_minutes" value="{{ $activity->duration_minutes }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Prix par personne</label>
            <div class="control">
                <input type="number" step="0.01" class="input" name="price_per_person" value="{{ $activity->price_per_person }}">
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Modifier l'activité</button>
            </div>
        </div>

    </form>
@endsection