@extends('layouts.app')

@section('title', 'Histoire')

@section('content')
    <div style="max-width: 900px; margin: auto; line-height: 1.6;">

        <h1 style="color: #2c3e50; text-align: center;">Histoire de la République du Congo</h1>
        <p style="text-align: center; font-size: 1.1em; color: #555; margin-bottom: 40px;">
            Des grands royaumes d'antan à la construction de l'État moderne.
        </p>

        <!-- Image principale d'en-tête -->
        <div class="img-container" style="text-align: center; margin-bottom: 40px;">
            <img src="{{ asset('images/histoire_congo.jpg') }}" alt="Histoire du Congo" style="width: 100%; max-height: 350px; object-fit: cover; border-radius: 8px;">
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 30px 0;">

        <!-- Boucle affichant chaque période historique du tableau -->
        @foreach($periodes as $periode)
            <div style="background: white; border-left: 5px solid #007bff; border: 1px solid #ddd; border-radius: 6px; padding: 25px; margin-bottom: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <span style="background: #e7f1ff; color: #0056b3; padding: 4px 10px; border-radius: 4px; font-size: 0.85em; font-weight: bold;">
                    {{ $periode['epoque'] }}
                </span>

                <h2 style="color: #2c3e50; margin-top: 10px;">{{ $periode['titre'] }}</h2>
                <p style="color: #445;">{{ $periode['description'] }}</p>

                <div class="img-container" style="text-align: center; margin-top: 15px;">
                    <img src="{{ asset($periode['image']) }}" alt="{{ $periode['titre'] }}" style="width: 100%; max-height: 250px; object-fit: cover; border-radius: 6px;">
                </div>
            </div>
        @endforeach

        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('contact') }}" class="btn">Contactez-nous pour en savoir plus</a>
        </div>

    </div>
@endsection
