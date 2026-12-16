@extends('layouts.app')

@section('title', 'Les Villes du Congo')

@section('content')
    <div style="max-width: 900px; margin: auto; line-height: 1.6;">

        <!-- En-tête de la page -->
        <h1 style="color: #2c3e50; text-align: center;">Les Grandes Villes de la République du Congo</h1>
        <p style="text-align: center; font-size: 1.1em; color: #555; margin-bottom: 40px;">
            Découverte des centres urbains majeurs qui façonnent la vie politique, économique et culturelle du pays.
        </p>

        <!-- Boucle pour afficher dynamiquement chaque ville du tableau -->
        @foreach($villes as $cle => $ville)
            <div style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">

                <!-- Nom de la ville -->
                <h2 style="color: #007bff; margin-top: 0;">{{ $ville['nom'] }}</h2>

                <!-- Rôle de la ville -->
                <p style="font-style: italic; color: #666; font-weight: bold;">Rôle : {{ $ville['role'] }}</p>

                <!-- Description -->
                <p>{{ $ville['description'] }}</p>

                <!-- Image de la ville (stockée dans public/images/) -->
                <div class="img-container" style="text-align: center; margin: 20px 0;">
                    <img src="{{ asset($ville['image']) }}" alt="{{ $ville['nom'] }}" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 6px;">
                </div>

                <!-- Bouton pour voir les détails (si tu utilises la route dynamique avec paramètre) -->
                <div style="text-align: right; margin-top: 15px;">
                    <a href="{{ route('ville.show', ['nom' => $cle]) }}" class="btn">En savoir plus sur {{ $ville['nom'] }}</a>
                </div>

            </div>
        @endforeach

    </div>
@endsection
