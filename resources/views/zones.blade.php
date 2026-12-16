@extends('layouts.app')

@section('title', 'Zones et Géographie')

@section('content')
    <div style="max-width: 900px; margin: auto; line-height: 1.6;">

        <!-- En-tête -->
        <h1 style="color: #2c3e50; text-align: center;">{{ $donneesGeographiques['titre'] }}</h1>
        <p style="text-align: center; font-size: 1.1em; color: #555; margin-bottom: 30px;">
            {{ $donneesGeographiques['description'] }}
        </p>

        <!-- Image principale -->
        <div class="img-container" style="text-align: center; margin-bottom: 40px;">
            <img src="{{ asset('images/fleuve_congo.jpg') }}" alt="Fleuve et paysages du Congo" style="width: 100%; max-height: 350px; object-fit: cover; border-radius: 8px;">
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 30px 0;">

        <!-- Section 1 : Le Climat -->
        <h2>1. Le Climat</h2>
        <div style="background: #f8f9fa; border-left: 4px solid #28a745; padding: 20px; border-radius: 4px; margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #333;">{{ $donneesGeographiques['climat']['type'] }}</h3>
            <p style="margin-bottom: 0;">{{ $donneesGeographiques['climat']['details'] }}</p>
        </div>

        <!-- Section 2 : Les Fleuves et Hydrographie -->
        <h2>2. Les Fleuves et le Réseau Hydrographique</h2>
        <div style="display: grid; gap: 15px; margin-bottom: 30px;">
            @foreach($donneesGeographiques['fleuves'] as $fleuve)
                <div style="background: white; border: 1px solid #ddd; padding: 15px; border-radius: 6px;">
                    <h3 style="margin: 0 0 5px 0; color: #007bff;">{{ $fleuve['nom'] }}</h3>
                    <p style="margin: 0; color: #555;">{{ $fleuve['description'] }}</p>
                </div>
            @endforeach
        </div>

        <!-- Section 3 : Les Reliefs et Paysages -->
        <h2>3. Les Reliefs et Grands Paysages</h2>
        <div style="display: grid; gap: 15px; margin-bottom: 40px;">
            @foreach($donneesGeographiques['reliefs'] as $relief)
                <div style="background: white; border: 1px solid #ddd; padding: 15px; border-radius: 6px;">
                    <h3 style="margin: 0 0 5px 0; color: #28a745;">{{ $relief['nom'] }}</h3>
                    <p style="margin: 0; color: #555;">{{ $relief['description'] }}</p>
                </div>
            @endforeach
        </div>

        <!-- Bouton de contact -->
        <div style="text-align: center;">
            <a href="{{ route('contact') }}" class="btn">Nous contacter</a>
        </div>

    </div>
@endsection
