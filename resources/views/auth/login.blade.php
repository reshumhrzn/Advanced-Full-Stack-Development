
<x-layouts.app title="Login">

    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

        <div class="text-center mb-6">

            <h2 class="text-2xl font-bold text-gray-900">
                Login
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Welcome back! Please log in to your account.
            </p>

        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">

            @csrf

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

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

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

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition-colors">
                Login
            </button>

        </form>

        <p class="text-sm text-center text-gray-600 mt-6">
            Don't have an account?

            <a href="{{ route('register') }}"
               class="text-blue-600 hover:text-blue-800 font-medium">
                Register
            </a>
        </p>

    </div>

</x-layouts.app>
