@extends('layouts.main')

@section('content')
    <div class="columns is-centered">
        <div class="column is-4">
            <div class="box">
                <h1 class="title">Inscription</h1>

                @if ($errors->any())
                    <div class="notification is-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="field">
                        <label class="label">Nom</label>
                        <div class="control">
                            <input type="text" class="input" name="name" value="{{ old('name') }}" required autofocus>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Email</label>
                        <div class="control">
                            <input type="email" class="input" name="email" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Mot de passe</label>
                        <div class="control">
                            <input type="password" class="input" name="password" required>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Confirmer le mot de passe</label>
                        <div class="control">
                            <input type="password" class="input" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-primary is-fullwidth">S'inscrire</button>
                        </div>
                    </div>

                    <p class="has-text-centered mt-3">
                        Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
@endsection