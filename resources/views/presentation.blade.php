@extends('layouts.app')

@section('title', 'Présentation du Pays')

@section('content')
    <div style="max-width: 900px; margin: auto; line-height: 1.6;">

        <!-- En-tête dynamique -->
        <h1 style="color: #2c3e50; text-align: center;">{{ $infosPays['titre'] }}</h1>
        <p style="text-align: center; font-size: 1.1em; color: #555; font-weight: bold; margin-bottom: 20px;">
            {{ $infosPays['sous_titre'] }}
        </p>
        <p style="text-align: center; color: #666; margin-bottom: 40px;">
            {{ $infosPays['description'] }}
        </p>

        <!-- Image principale (remplacée par ton asset local) -->
        <div class="img-container" style="text-align: center; margin-bottom: 40px;">
            <img src="{{ asset('images/presentation_congo.jpg') }}" alt="Paysages du Congo" style="width: 100%; max-height: 350px; object-fit: cover; border-radius: 8px;">
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 30px 0;">

        <!-- Boucle pour afficher les points clés du pays -->
        <div style="display: grid; gap: 20px; margin-bottom: 40px;">
            @foreach($infosPays['points_cles'] as $point)
                <div style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <h3 style="color: #007bff; margin-top: 0;">{{ $point['titre'] }}</h3>
                    <p style="margin-bottom: 0; color: #444;">{{ $point['texte'] }}</p>
                </div>
            @endforeach
        </div>

        <!-- Ton bouton interactif d'origine -->
        <div style="text-align: center;">
            <button class="btn" onclick="alert('Bienvenue sur le site dédié à la République du Congo !')" style="background: #007bff; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 1em;">En savoir plus</button>
        </div>

    </div>
@endsection
