
<x-layouts.app title="Register">

    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

        <div class="text-center mb-6">

            <h2 class="text-2xl font-bold text-gray-900">
                Register
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Create your account to get started.
            </p>

        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">

            @csrf

            <div>

                <label for="name"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >

            </div>

            <div>

                <label for="email"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >

            </div>

            <div>

                <label for="password"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >

            </div>

            <div>

                <label for="password_confirmation"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >

            </div>

            @if ($errors->any())

                <div class="p-4 rounded-md border border-red-200 bg-red-50 text-red-700">

                    @foreach ($errors->all() as $error)

                        <p class="text-sm">{{ $error }}</p>

                    @endforeach

                </div>

            @endif

            <button type="submit"
                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition-colors">
                Register
            </button>

        </form>

        <p class="text-sm text-center text-gray-600 mt-6">
            Already have an account?

            <a href="{{ route('login') }}"
               class="text-blue-600 hover:text-blue-800 font-medium">
                Login
            </a>
        </p>

    </div>

</x-layouts.app>
