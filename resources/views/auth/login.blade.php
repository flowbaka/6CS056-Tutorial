@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <label>
            <input name="remember" type="checkbox" value="1">
            Remember me
        </label>

        <p>
            <button type="submit">Log in</button>
            <a href="{{ route('register') }}">Create an account</a>
        </p>
    </form>
@endsection