@extends('layouts.app')

@section('title', 'Culture et Traditions')

@section('content')
    <div style="max-width: 900px; margin: auto; line-height: 1.6;">

        <h1 style="color: #2c3e50; text-align: center;">{{ $donneesCulture['titre'] }}</h1>
        <p style="text-align: center; font-size: 1.1em; color: #555; margin-bottom: 40px;">
            {{ $donneesCulture['description'] }}
        </p>

        @foreach($donneesCulture['piliers'] as $pilier)
            <div style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <h2 style="color: #007bff; margin-top: 0;">{{ $pilier['titre'] }}</h2>
                <p>{{ $pilier['description'] }}</p>

                <div class="img-container" style="text-align: center; margin-top: 20px;">
                    <img src="{{ asset($pilier['image']) }}" alt="{{ $pilier['titre'] }}" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 6px;">
                </div>
            </div>
        @endforeach

        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ route('contact') }}" class="btn">Nous contacter</a>
        </div>
    </div>
@endsection
