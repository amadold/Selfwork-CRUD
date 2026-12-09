<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>CRUD</title>
</head>

<body>

    <main class="container">
        @auth
            <h3 class="my-10">Welcome {{ Auth::user()->name }}</h3>
        @endauth
        {{ $slot }}
    </main>

    <footer>
        <p class="text-center">Aulab project: Laravel DB</p>
    </footer>

    @vite('resources/js/app.js')
</body>

</html>
