@extends('layouts.app')

@section('title', 'छत्तीसगढ़ न्यूज़ एक्सप्रेस | तेज़ और सरल समाचार')

@section('content')
    <div class="di-feed-shell">
        <section class="di-feed" aria-label="ताज़ा समाचार">
            <div id="articleFeedList">
                @forelse($articles as $item)
                    @include('news.partials.article-row', ['item' => $item])
                @empty
                    <div class="di-empty">
                        <p style="margin: 0; font-weight: 600;">वर्तमान में कोई समाचार उपलब्ध नहीं है।</p>
                    </div>
                @endforelse
            </div>

            @if($articles->hasMorePages())
                <div class="di-load-more-wrap">
                    <a href="{{ $articles->nextPageUrl() }}" class="di-load-more-btn" data-load-more data-next-url="{{ $articles->nextPageUrl() }}">
                        और ख़बरें लोड करें
                    </a>
                </div>
            @endif
        </section>

        @include('news.partials.trending-sidebar')
    </div>
@endsection
