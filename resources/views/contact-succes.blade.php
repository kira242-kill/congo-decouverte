@extends('layouts.app')

@section('title', 'Message Envoyé')

@section('content')
    <div style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">

        <h1 style="color: #28a745; margin-top: 0;">Message bien reçu !</h1>
        <p style="color: #666; font-size: 1.1em; margin-bottom: 30px;">Merci <strong>{{ $donneesFormulaire['nom'] }}</strong>, votre message a bien été pris en compte.</p>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 6px; text-align: left; margin-bottom: 30px; border: 1px solid #ddd;">
            <p style="margin: 0 0 10px 0;"><strong>E-mail :</strong> {{ $donneesFormulaire['email'] }}</p>
            <p style="margin: 0;"><strong>Message :</strong> {{ $donneesFormulaire['message'] }}</p>
        </div>

        <a href="{{ route('contact') }}" class="btn" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Envoyer un autre message</a>

    </div>
@endsection
