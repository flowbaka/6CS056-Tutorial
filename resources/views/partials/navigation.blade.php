<aside class="w-full md:w-64 bg-gray-900 text-white flex flex-col justify-between shrink-0">
    <div>
        <div class="px-6 py-5 border-b border-gray-800">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white">
                Student &amp; Course
            </a>
        </div>

        <nav aria-label="Main navigation" class="p-4 space-y-1">
            <a href="{{ route('home') }}"
               class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Home
            </a>

            @auth
                <a href="{{ route('students.index') }}"
                   class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <a href="{{ route('courses.index') }}"
                   class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
            @endauth
        </nav>
    </div>

    <div class="p-4 border-t border-gray-800">
        @auth
            <div class="mb-3 px-2">
                <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 capitalize">{{ auth()->user()->role }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full text-left px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white transition cursor-pointer">
                    Log out
                </button>
            </form>
        @endauth

        @guest
            <div class="space-y-1">
                <a href="{{ route('login') }}"
                   class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Log in
                </a>
                <a href="{{ route('register') }}"
                   class="block px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'bg-blue-600 text-white hover:bg-blue-700' }}">
                    Register
                </a>
            </div>
        @endguest
    </div>
</aside>
