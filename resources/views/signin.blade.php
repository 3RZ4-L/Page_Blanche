@extends('layouts.mainLayout')

@section('title', 'Signin')

@section('content')
    <h1>Signin</h1>

    <form action="{{ route('user_authenticate') }}" method="post">
        @csrf
        <div class="form-row">
            <label for="login">Login</label>
            <input type="text" id="login" name="login" required autofocus>
        </div>
        <div class="form-row">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <input type="submit" value="Signin">
    </form>

    <p>
        If you don't have an account, <a href="{{ route('view_signup') }}">signup</a> first.
    </p>
@endsection
