@extends('layouts.main')

@section('content')
    <div class="columns is-centered">
        <div class="column is-4">
            <div class="box">
                <h1 class="title is-4">Mot de passe oublié</h1>
                <p class="has-text-grey mb-4">Entrez votre email — nous vous enverrons un code à 6 chiffres.</p>

                @if (session('status'))
                    <div class="notification is-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="notification is-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.code.send') }}">
                    @csrf
                    <div class="field">
                        <label class="label">Email</label>
                        <div class="control">
                            <input type="email" class="input" name="email" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>
                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-primary is-fullwidth">Envoyer le code</button>
                        </div>
                    </div>
                    <p class="has-text-centered mt-3">
                        <a href="{{ route('login') }}">← Retour à la connexion</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
@endsection