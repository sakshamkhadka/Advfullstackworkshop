@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>

    @include('partials.errors')

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>
        <br>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>
        <br>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>
        <br>

        <div>
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>
        <br>

        <button type="submit">Register</button>
    </form>

    <br>
    <a href="{{ route('login') }}">Already have an account? Login</a>
@endsection
