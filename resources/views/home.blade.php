@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <div style="max-width: 900px; margin: auto; line-height: 1.6; text-align: center;">

        <!-- En-tête de bienvenue -->
        <h1 style="color: #2c3e50; font-size: 2.2em; margin-bottom: 15px;">{{ $accueilData['titre'] }}</h1>
        <p style="font-size: 1.15em; color: #555; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">
            {{ $accueilData['sous_titre'] }}
        </p>

        <!-- Image principale locale avec asset() -->
        <div class="img-container" style="margin-bottom: 40px;">
            <img src="{{ asset($accueilData['image_banniere']) }}" alt="Congo Brazzaville - Accueil" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        </div>

        <!-- Bouton principal de découverte -->
        <div style="margin-bottom: 50px;">
            <a href="{{ route('presentation') }}" class="btn" style="background: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-size: 1.1em; font-weight: bold; display: inline-block; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Découvrir le pays en détail &rarr;
            </a>
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 40px 0;">

        <!-- Grille des accès rapides vers les autres pages -->
        <h2 style="color: #2c3e50; margin-bottom: 30px;">Les grands thèmes du site</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; text-align: left; margin-bottom: 40px;">
            @foreach($accueilData['sections_rapides'] as $section)
                <div style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3 style="color: #007bff; margin-top: 0; margin-bottom: 10px;">{{ $section['titre'] }}</h3>
                        <p style="color: #666; font-size: 0.95em; margin-bottom: 20px;">{{ $section['description'] }}</p>
                    </div>
                    <div>
                        <a href="{{ route($section['route']) }}" style="color: #007bff; text-decoration: none; font-weight: bold; font-size: 0.9em;">
                            {{ $section['btn_texte'] }} &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
