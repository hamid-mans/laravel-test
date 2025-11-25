@extends('layouts.base')

@section('content')

    <h1>Inscription</h1>

    <form action="{{ route('register') }}" method="POST" class="ui form">
        @csrf

        <div class="field">
            <label for="name">Nom d'utilisateur</label>
            <input type="text" id="name" name="name" placeholder="Nom">
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" name="email" placeholder="Email">
        </div>
        
        <div class="two fields">
            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" placeholder="Mot de passe">
            </div>
            
            <div class="field">
                <label for="password_confirmation">Confirmez votre mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirmer">
            </div>
        </div>
        

        <div class="field">
            <button type="submit" class="ui purple button">Créer mon compte</button>
        </div>
    </form>

    @if($errors->any())
        <div>{{ $errors->first() }}</div>
    @endif

@endsection