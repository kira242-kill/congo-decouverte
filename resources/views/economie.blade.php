@extends('layouts.app')

@section('title', 'Économie')

@section('content')
    <div style="max-width: 900px; margin: auto; line-height: 1.6;">

        <!-- En-tête dynamique -->
        <h1 style="color: #2c3e50; text-align: center;">{{ $donneesEconomiques['titre'] }}</h1>
        <p style="text-align: center; font-size: 1.1em; color: #555; margin-bottom: 30px;">
            {{ $donneesEconomiques['description'] }}
        </p>

        <!-- Image d'illustration (stockée dans public/images/) -->
        <div class="img-container" style="text-align: center; margin-bottom: 40px;">
            <img src="{{ asset('images/port_pointe_noire.jpg') }}" alt="Économie et Port de Pointe-Noire" style="width:100%; max-height:350px; object-type:cover; border-radius:8px;">
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 30px 0;">

        <!-- Section 1 : Ressources et Secteurs Clés (Boucle foreach) -->
        <h2>1. Les Stocks de Ressources et Secteurs Stratégiques</h2>
        <div style="display: grid; gap: 20px; margin-top: 20px;">
            @foreach($donneesEconomiques['ressources'] as $ressource)
                <div style="background: #f9f9f9; border-left: 4px solid #007bff; padding: 15px; border-radius: 4px;">
                    <h3 style="margin: 0 0 8px 0; color: #333;">{{ $ressource['nom'] }}</h3>
                    <p style="margin: 0; color: #666;">{{ $ressource['role'] }}</p>
                </div>
            @endforeach
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 40px 0;">

        <!-- Section 2 : Dette et Défis Financiers -->
        <h2>2. Défis Financiers, Dette et Perspectives</h2>
        <div style="background: #fff3cd; border: 1px solid #ffeeba; padding: 20px; border-radius: 6px; color: #856404;">
            <p style="margin-top: 0;"><strong>Situation de la dette :</strong> {{ $donneesEconomiques['defis_financiers']['sujet_dette'] }}</p>
            <p style="margin-bottom: 0;"><strong>Cap de diversification :</strong> {{ $donneesEconomiques['defis_financiers']['strategie'] }}</p>
        </div>

    </div>
@endsection
