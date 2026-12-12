@extends('layouts.mainLayout')

@section('title', 'Entry')

@section('content')
    @if ($entries->isEmpty())
        <h1>Your entries</h1>
        <p>You have no pages</p>
    @else
        <h1>You have {{ count($entries) }} page{{ count($entries) > 1 ? 's' : '' }}</h1>

        @foreach ($entries as $index => $entry)
            <div class="entry-page" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                <div class="entry-card">
                    <h2>{{ $entry->title }}</h2>

                    @if ($entry->image)
                        <img src="{{ asset('storage/' . $entry->image) }}" alt="" class="entry-image">
                    @endif

                    @foreach ($entry->blocks as $block)
                        @switch($block['style'])
                            @case('titre1') <h3 class="entry-titre1">{{ $block['text'] }}</h3> @break
                            @case('titre2') <h4 class="entry-titre2">{{ $block['text'] }}</h4> @break
                            @case('titre3') <h5 class="entry-titre3">{{ $block['text'] }}</h5> @break
                            @case('citation') <blockquote class="entry-citation">{{ $block['text'] }}</blockquote> @break
                            @default <p class="entry-body">{{ $block['text'] }}</p>
                        @endswitch
                    @endforeach
                </div>
                <p class="entry-counter">Page {{ $index + 1 }} / {{ count($entries) }}</p>
            </div>
        @endforeach

        <div class="entry-nav">
            <button type="button" id="prevEntry" class="btn-secondary" disabled>&laquo; Previous</button>
            <button type="button" id="nextEntry" class="btn-secondary">Next &raquo;</button>
        </div>

        <script>
            var current = 0;
            var pages = document.querySelectorAll('.entry-page');
            var prevBtn = document.getElementById('prevEntry');
            var nextBtn = document.getElementById('nextEntry');

            function showPage() {
                for (var i = 0; i < pages.length; i++) {
                    pages[i].style.display = (i === current) ? 'block' : 'none';
                }
                prevBtn.disabled = (current === 0);
                nextBtn.disabled = (current === pages.length - 1);
            }

            prevBtn.onclick = function () {
                if (current > 0) { current = current - 1; showPage(); }
            };

            nextBtn.onclick = function () {
                if (current < pages.length - 1) { current = current + 1; showPage(); }
            };
        </script>
    @endif

    <p class="back-link">
        Go back to <a href="{{ route('view_account') }}">Home</a>
    </p>
@endsection