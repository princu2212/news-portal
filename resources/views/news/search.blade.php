@extends('layouts.app')

@section('title', 'खोज: ' . $query . ' | छत्तीसगढ़ न्यूज़ एक्सप्रेस')

@section('content')
    <div class="di-feed-heading">
        <h1>खोज: “{{ $query }}”</h1>
        @if($articles->total() > 0)
            <span class="di-feed-count">{{ $articles->total() }} परिणाम</span>
        @endif
    </div>

    <div class="di-feed-shell" style="margin-top: 0;">
        <section class="di-feed" style="border-top: none;" aria-label="खोज परिणाम">
            <div id="articleFeedList">
                @forelse($articles as $item)
                    @include('news.partials.article-row', ['item' => $item])
                @empty
                    <div class="di-empty">
                        <p style="margin: 0 0 12px; font-weight: 600;">“{{ $query }}” के लिए कोई समाचार नहीं मिला।</p>
                        <a href="{{ route('news.index') }}" class="di-primary-btn">सभी ख़बरें देखें</a>
                    </div>
                @endforelse
            </div>

            @if($articles->hasMorePages())
                <div class="di-load-more-wrap">
                    <a href="{{ $articles->nextPageUrl() }}" class="di-load-more-btn" data-load-more data-next-url="{{ $articles->nextPageUrl() }}">
                        और परिणाम लोड करें
                    </a>
                </div>
            @endif
        </section>

        @include('news.partials.trending-sidebar')
    </div>
@endsection
