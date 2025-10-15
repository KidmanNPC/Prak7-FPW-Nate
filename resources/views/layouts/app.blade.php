<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Just Lib</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-gray-300 font-sans">
    
    @include('components.navbar')

    <main class="container mx-auto px-4 py-8 pt-24">
        @yield('content')
    </main>

</body>
</html>