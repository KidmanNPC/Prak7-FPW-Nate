<nav class="bg-white dark:bg-gray-800 shadow-md">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <a href="/home" class="text-xl font-bold text-gray-800 dark:text-white">Perpustakaan</a>
            <ul class="flex items-center space-x-4">
                <li><a href="/home" class="text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white">Home</a></li>
                <li><a href="/buku" class="text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white">Buku</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>