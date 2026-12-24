@extends('layouts.app')

@section('title', 'छत्तीसगढ़ न्यूज़ एक्सप्रेस | तेज़ और सरल समाचार')

@section('content')
    <div class="di-feed-shell">
        <!-- Main Headline Feed -->
        <section class="di-feed" aria-label="ताज़ा समाचार">
            @forelse($articles as $item)
                @include('news.partials.article-row', ['item' => $item])
            @empty
                <div class="di-empty">
                    <p style="margin: 0; font-weight: 600;">वर्तमान में कोई समाचार उपलब्ध नहीं है।</p>
                </div>
            @endforelse

            @if($articles->hasPages())
                <div class="di-pagination" style="padding-top: 24px;">
                    {{ $articles->links() }}
                </div>
            @endif
        </section>

        <!-- Minimal Sticky Sidebar -->
        @include('news.partials.trending-sidebar')
    </div>
@endsection
