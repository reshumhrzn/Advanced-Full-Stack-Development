<x-layouts.app title="Login">

    <h2>Login</h2>

    <form action="{{ route('login') }}" method="POST">

        @csrf

        <div>
            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div>
            <label>Password</label>

            <input
                type="password"
                name="password"
                required
            >
        </div>

        @error('email')
            <p style="color:red">{{ $message }}</p>
        @enderror

        @error('password')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">Register</a>
    </p>

</x-layouts.app>