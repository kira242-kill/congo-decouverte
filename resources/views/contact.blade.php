@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <div style="max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">

        <h1 style="color: #2c3e50; text-align: center; margin-top: 0;">Contactez-nous</h1>
        <p style="text-align: center; color: #666; margin-bottom: 30px;">Une question sur le Congo ? Laissez-nous un message.</p>

        <!-- Affichage des erreurs de validation si l'utilisateur oublie un champ -->
        @if ($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Le formulaire pointe vers la route POST -->
        <form action="{{ route('contact.envoyer') }}" method="POST">
            @csrf <!-- Jeton de sécurité obligatoire dans Laravel -->

            <div style="margin-bottom: 20px;">
                <label for="nom" style="display: block; margin-bottom: 5px; font-weight: bold;">Votre Nom :</label>
                <input type="text" id="nom" name="nom" value="{{ old('nom') }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">Votre E-mail :</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="message" style="display: block; margin-bottom: 5px; font-weight: bold;">Votre Message :</label>
                <textarea id="message" name="message" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required>{{ old('message') }}</textarea>
            </div>

            <div style="text-align: center;">
                <button type="submit" class="btn" style="background: #007bff; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-size: 1em;">Envoyer le message</button>
            </div>

        </form>

    </div>
@endsection
