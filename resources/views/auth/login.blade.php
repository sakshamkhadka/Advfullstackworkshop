@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    @include('partials.errors')

    <form action="{{ route('login') }}" method="POST">
        @csrf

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

        <button type="submit">Login</button>
    </form>

    <br>
    <a href="{{ route('register') }}">Create an account</a>
@endsection
