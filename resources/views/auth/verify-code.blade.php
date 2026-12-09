@extends('layouts.main')

@section('content')
    <div class="columns is-centered">
        <div class="column is-4">
            <div class="box">
                <h1 class="title is-4">Vérifier le code</h1>
                <p class="has-text-grey mb-4">Entrez le code à 6 chiffres reçu par email.</p>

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

                <form method="POST" action="{{ route('password.code.check') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('email') }}">
                    <div class="field">
                        <label class="label">Code à 6 chiffres</label>
                        <div class="control">
                            <input type="text" class="input" name="code" maxlength="6" placeholder="123456" required autofocus>
                        </div>
                    </div>
                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-primary is-fullwidth">Vérifier le code</button>
                        </div>
                    </div>
                    <p class="has-text-centered mt-3">
                        <a href="{{ route('password.code.request') }}">← Renvoyer un code</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
@endsection