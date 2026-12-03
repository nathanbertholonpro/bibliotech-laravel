@extends('layouts.app', ['title' => 'Connexion'])

@section('content')
<div class="container" style="max-width: 520px">
    <h1 class="h2 mb-4">Connexion</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Adresse e-mail</label>
            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email"
                   value="{{ old('email') }}" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Mot de passe</label>
            <input class="form-control" id="password" name="password" type="password" required>
        </div>
        <button class="btn btn-primary" type="submit">Se connecter</button>
        <a class="btn btn-link" href="{{ route('register') }}">Créer un compte</a>
    </form>
</div>
@endsection
