@extends('layouts.app')

@section('title', $district->name . ' | छत्तीसगढ़ न्यूज़ एक्सप्रेस')
@section('og_title', $district->name . ' समाचार | छत्तीसगढ़ न्यूज़ एक्सप्रेस')

@section('content')
    <div class="di-feed-heading">
        <h1>{{ $district->name }}</h1>
        <span class="di-feed-count">{{ $articles->total() }} ख़बरें</span>
    </div>

    <div class="di-feed-shell" style="margin-top: 0;">
        <section class="di-feed" style="border-top: none;" aria-label="{{ $district->name }} समाचार">
            <div id="articleFeedList">
                @forelse($articles as $item)
                    @include('news.partials.article-row', ['item' => $item])
                @empty
                    <div class="di-empty">
                        <p style="margin: 0; font-weight: 600;">इस जिले के लिए अभी कोई समाचार उपलब्ध नहीं है।</p>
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
