<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .form-container {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }
        .form-container.loaded {
            opacity: 1;
            transform: scale(1);
        }
    </style>
</head>

<body class="bg-slate-900">
    <div class="fixed top-0 left-0 w-full h-full bg-cover bg-center z-[-1]" style="background-image: url('{{ asset('images/FF XV.jpg') }}'); filter: blur(8px) brightness(0.6);"></div>

    <div class="flex items-center justify-center min-h-screen p-4">
        <div id="form-card" class="form-container w-full max-w-md bg-slate-800/60 backdrop-blur-md border border-slate-700 rounded-2xl shadow-lg p-8">
            @if (session('success'))
                <div class="bg-green-500/20 border border-green-500 text-green-300 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-300 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <span class="block sm:inline">{{ $errors->first() }}</span>
                </div>
            @endif

            <h1 class="text-3xl font-bold text-center text-white mb-6">Login</h1>
            <form action="{{ route('login.post') }}" method="post" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-slate-400 font-bold mb-2">Email:</label>
                    <input type="email" id="email" name="email" required class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all placeholder:text-slate-500">
                </div>
                <div>
                    <label for="password" class="block text-slate-400 font-bold mb-2">Password:</label>
                    <input type="password" id="password" name="password" required class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all placeholder:text-slate-500">
                </div>
                <div class="flex items-center justify-between pt-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg focus:outline-none focus:shadow-outline transform hover:-translate-y-1 transition-all duration-300 shadow-lg shadow-blue-600/30 hover:shadow-blue-600/50">
                        Login
                    </button>
                    <a href="{{ route('register') }}" class="inline-block align-baseline font-bold text-sm text-green-400 hover:text-green-300 transition-colors duration-300">
                        Don't have an account?
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('form-card').classList.add('loaded');
        });
    </script>
</body>
</html>
