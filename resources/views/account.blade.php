@extends('layouts.mainLayout')

@section('title', 'Account')

@section('content')
    <h1>Account</h1>
    <p>
        Hello {{ session('user')->login() }} !<br>
        Welcome on your account.
    </p>

    <div class="account-poem">
        @if ($randomPoem)
            <div class="random-poem">
                <p style="white-space: pre-line;">{{ $randomPoem->content }}</p>
                @if ($randomPoem->author)
                    <p style="text-align:right;">— {{ $randomPoem->author }}</p>
                @endif
            </div>
        @endif
    </div>

    <div class="account-grid">
        <form action="{{ route('user_showentry') }}" method="POST">
            @csrf
            <button type="submit" class="notebook-btn" aria-label="Read my entries">
                <img src="{{ asset('img/notebook.png') }}" alt="" class="notebook-img">
            </button>
            <img src="{{ asset('img/pen.png') }}" alt="" class="pen-img">
        </form>

        <ul class="action-list">
            <li><h2><a href="{{ route('view_formentry') }}" class="new-entry-link">New Entry</a></h2></li>
            <li><a href="{{ route('view_formpassword') }}">Change password</a></li>
        </ul>
    </div>
    <div class="account-buttons">
        <form action="{{ route('user_signout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-secondary">Sign out</button>
        </form>
        <form action="{{ route('user_deleteuser') }}" method="POST">
            @csrf
            <button type="submit" class="btn-danger">Delete my account</button>
        </form>
    </div>
@endsection