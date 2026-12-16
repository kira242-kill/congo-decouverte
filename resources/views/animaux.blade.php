@extends('layouts.app')

@section('title', 'Faune et Animaux')

@section('content')
    <div style="max-width: 900px; margin: auto;">
        <h1 style="text-align: center; color: #2c3e50;">La Faune et les Animaux de la République du Congo</h1>
        <p style="text-align: center; margin-bottom: 40px;">Découverte des espèces emblématiques de nos écosystèmes forestiers.</p>

        <!-- Boucle pour afficher chaque animal du tableau -->
        @foreach($animaux as $animal)
            <div style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <h2>{{ $animal['nom'] }}</h2>
                <p><strong>Parc / Réserve :</strong> {{ $animal['parc'] }}</p>
                <p><strong>Habitat :</strong> {{ $animal['habitat'] }}</p>
                <p>{{ $animal['description'] }}</p>

                <!-- Affichage de l'image stockée dans public/images/ -->
                <div class="img-container" style="text-align: center; margin-top: 15px;">
                    <img src="{{ asset($animal['image']) }}" alt="{{ $animal['nom'] }}" style="max-width: 100%; height: 250px; object-fit: cover; border-radius: 6px;">
                </div>
            </div>
        @endforeach
    </div>
@endsection
