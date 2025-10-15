<nav class="bg-gray-800/60 backdrop-blur-md border-b border-gray-700/50 fixed top-0 left-0 w-full z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <a href="/home" class="text-2xl font-bold text-white hover:text-sky-400 transition-colors duration-300">
                Just Library
            </a>
            <div class="flex items-center space-x-6">
                <a href="/home" class="relative text-gray-300 hover:text-white transition-colors duration-300 group">
                    Home
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-sky-400 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 ease-out {{ request()->is('home') ? 'scale-x-100' : '' }}"></span>
                </a>
                <a href="/buku" class="relative text-gray-300 hover:text-white transition-colors duration-300 group">
                    Buku
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-sky-400 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 ease-out {{ request()->is('buku*') ? 'scale-x-100' : '' }}"></span>
                </a>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg shadow-red-600/30 hover:shadow-red-600/50">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

