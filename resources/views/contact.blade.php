@extends('layouts/main')

@section('content')
    <h1>Formulaire de contact</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="/contact">
        @csrf
        <div class="field">
            <label class="label">Nom</label>
            <div class="control">
                <input type="text" class="input" name="nom">
            </div>
        </div>
        <div class="field">
            <label class="label">Email</label>
            <div class="control">
                <input type="email" class="input" name="email">
            </div>
        </div>
        <div class="field">
            <label class="label">Message</label>
            <div class="control">
                <textarea class="textarea" name="message"></textarea>
            </div>
        </div>
        <div class="button">
            <button type="submit">Envoyer</button>
        </div>
    </form>
@endsection
