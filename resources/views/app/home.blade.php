@extends('layouts.base')

@section('title', 'Home')

@section('content')
    <h1>Bienvenue sur MoodFlow+</h1>

    <div class="ui message">
        <div class="header">
            Comment MoodFlow+ fonctionne ?
        </div>
        <br>
        <p style="text-align: justify">
            Cette plateforme vous permet de définir quotidiennement votre humeur en fonction des évènenments de la journée. Vous pouvez détailler certaines actions de votre journée, MoodFlow+ vous permet de créer votre journal personnel et personnalisé par jour. La plateforme vous offre également une statistique hebdomadaire de votre humeur afin d'avoir en visuel votre état mental sur une semaine.
        </p>
        <h4>
            MoodFlow+ est une application gratuite créé pour vous
        </h4>

		<a href="{{ route('dashboard') }}" style="letter-spacing: 2px" class="ui purple button">
			OUVRIR LA PLATEFORME
		</a>
    </div>
@endsection