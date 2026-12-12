@if (session('message'))
    <div class="alert alert-message">
        {{ session('message') }}
    </div>
@endif
