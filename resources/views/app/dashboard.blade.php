@extends('layouts.base')

@section('content')
    <h1>Commence à noter</h1>

    <form action="{{ route('dashboard') }}" method="POST" class="ui form">
        @csrf

        <div class="two fields">
            <div class="field">
                <label for="title">Titre</label>
                <input type="text" name="title" id="title" placeholder="Titre">
            </div>
            
            <div class="field">
                <label for="author">Auteur</label>
                <input type="text" name="author" id="author" placeholder="Auteur">
            </div>
       </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea name="description" id="description" placeholder="Description"></textarea>
        </div>

        <div class="field">
            <button type="submit" class="ui purple button">
                Ajouter
            </button>
        </div>
    </form>

    <br><hr><br>

    @foreach ($posts as $post)
        <div class="ui message">
            <h2>{{ $post['title'] }}</h2>
            <h5>Auteur : {{ $post['author'] }}</h5>

            <p>
                {{ $post['description'] }}
            </p>

            <br><br>

            <form method="POST" action="{{ route('delete-post', $post) }}">
                @csrf
                @method("DELETE")
                <button type="submit" class="ui red button">Supprimer</button>
            </form>
        </div>
    @endforeach

    <br><br>

@endsection