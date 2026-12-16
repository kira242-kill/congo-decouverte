@extends('layouts.app')

@section('title', $ville['nom'])

@section('content')
    <div style="max-width: 800px; margin: auto; line-height: 1.6; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">

        <!-- Nom de la ville -->
        <h1 style="color: #2c3e50; margin-top: 0; text-align: center;">{{ $ville['nom'] }}</h1>

        <!-- Rôle de la ville -->
        <p style="font-style: italic; font-size: 1.1em; color: #666; text-align: center; font-weight: bold; margin-bottom: 25px;">
            {{ $ville['role'] }}
        </p>

        <!-- Image principale de la ville -->
        <div class="img-container" style="text-align: center; margin: 25px 0;">
            <img src="{{ asset($ville['image']) }}" alt="{{ $ville['nom'] }}" style="width: 100%; max-height: 350px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        </div>

        <!-- Description complète -->
        <div style="margin-top: 25px; font-size: 1.05em; color: #333;">
            <p>{{ $ville['description'] }}</p>
        </div>

        <!-- Bouton de retour vers la liste des villes -->
        <div style="margin-top: 40px; text-align: center;">
            <a href="{{ route('villes') }}" class="btn" style="background: #6c757d; padding: 10px 25px; text-decoration: none; color: white; border-radius: 5px; display: inline-block;">
                &larr; Retour à la liste des villes
            </a>
        </div>

    </div>
@endsection
