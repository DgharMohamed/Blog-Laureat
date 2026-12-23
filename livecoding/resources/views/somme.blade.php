<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-md text-center">
        <h1 class="text-2xl font-bold mb-6">
            Calculatrice
        </h1>

        <h2 class="text-xl">X : {{ $x }}</h2>
        <h2 class="text-xl">+</h2>
        <h2 class="text-xl">Y : {{ $y }}</h2>
        <h2 class="text-xl">=</h2>

        <h2 class="text-2xl font-bold text-green-600">
            {{ $somme }}
        </h2>
    </div>

</body>
</html>
