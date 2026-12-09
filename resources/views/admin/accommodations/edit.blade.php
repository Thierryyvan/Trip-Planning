@extends('layouts.main')

@section('content')
    <h1>Modification d'hébergement</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/accommodations/{{ $accommodation->id }}">
        @method('PUT')
        @csrf

        <div class="field">
            <label class="label">Destination</label>
            <div class="control">
                <div class="select">
                    <select name="destination_id">
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination->id }}" {{ $accommodation->destination_id == $destination->id ? 'selected' : '' }}>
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
                <input type="text" class="input" name="title" value="{{ $accommodation->title }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Nombre de nuits</label>
            <div class="control">
                <input type="number" class="input" name="nights" value="{{ $accommodation->nights }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Prix par nuit</label>
            <div class="control">
                <input type="number" step="0.01" class="input" name="price_per_night" value="{{ $accommodation->price_per_night }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Capacité (personnes)</label>
            <div class="control">
                <input type="number" class="input" name="capacity" value="{{ $accommodation->capacity }}">
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Modifier l'hébergement</button>
            </div>
        </div>

    </form>
@endsection