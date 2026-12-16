<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>République du Congo - @yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        .container { padding: 30px; max-width: 1000px; margin: auto; background: white; min-height: 70vh; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; margin-top: 10px; }
        .btn:hover { background: #0056b3; }
        .img-container { text-align: center; margin: 20px 0; }
        .img-container img { max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0px 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <!-- Inclusion de la barre de navigation -->
    @include('partials.nav')

    <!-- Contenu dynamique de chaque page -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Inclusion du pied de page -->
    @include('partials.footer')

</body>
</html>
