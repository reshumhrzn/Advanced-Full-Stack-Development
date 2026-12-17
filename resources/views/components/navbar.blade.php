
<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <!-- Application Name -->
            <div class="text-xl font-bold">
                Training Institute
            </div>

            <!-- Navigation Links -->
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-6">

                @guest

                    <a href="{{ route('register') }}"
                       class="px-3 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        Login
                    </a>

                @endguest


                @auth

                    <a href="{{ route('courses.index') }}"
                       class="px-3 py-2 rounded-md transition-colors {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'hover:bg-gray-700' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="px-3 py-2 rounded-md transition-colors {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'hover:bg-gray-700' }}">
                        Students
                    </a>

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit"
                                class="w-full text-left px-3 py-2 rounded-md bg-red-600 hover:bg-red-700 transition-colors cursor-pointer">
                            Logout
                        </button>

                    </form>

                @endauth

            </div>

        </div>

    </div>
</nav>
