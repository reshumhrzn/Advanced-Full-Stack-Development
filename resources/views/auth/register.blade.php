<x-layouts.app title="Register">

    <h2>Register</h2>

    <form action="{{ route('register') }}" method="POST">

        @csrf

        <div>
            <label>Name</label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
            >
        </div>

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

        <div>
            <label>Confirm Password</label>

            <input
                type="password"
                name="password_confirmation"
                required
            >
        </div>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <p style="color:red">{{ $error }}</p>
            @endforeach
        @endif

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>

</x-layouts.app>