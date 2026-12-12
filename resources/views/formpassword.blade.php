@extends('layouts.mainLayout')

@section('title', 'Change password')

@section('content')
    <h1>Change password</h1>

    <form action="{{ route('user_changepassword') }}" method="post">
        @csrf
        <div class="form-row">
            <label for="newpassword">New password</label>
            <input type="password" id="newpassword" name="newpassword" required>
        </div>
        <div class="form-row">
            <label for="confirmpassword">Confirm password</label>
            <input type="password" id="confirmpassword" name="confirmpassword" required>
        </div>
        <input type="submit" value="Change my password">
    </form>

    <p class="back-link">
        Go back to <a href="{{ route('view_account') }}">Home</a>.
    </p>
@endsection
