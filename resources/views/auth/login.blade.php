@extends('layouts.base')

@section('content')
<h1>Connexion</h1>

<form action="/login" method="POST" class="ui form">
    @csrf

    @if($errors->any())
        <div class="ui red message"></div>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif
   
    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Email">
    </div>

    <div class="field">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Mot de passe">
    </div>

    <div class="field">
        <button class="ui purple button" type="submit">Se connecter</button>
    </div>
</form>



@endsection