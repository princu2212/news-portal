@extends('layouts.app')

@section('title', $category->name . ' | छत्तीसगढ़ न्यूज़ एक्सप्रेस')

@section('content')
    <div class="di-feed-heading">
        <h1>{{ $category->name }}</h1>
        <span class="di-feed-count">{{ $articles->total() }} ख़बरें</span>
    </div>

    <div class="di-feed-shell" style="margin-top: 0;">
        <section class="di-feed" style="border-top: none;" aria-label="{{ $category->name }} समाचार">
            @forelse($articles as $item)
                @include('news.partials.article-row', ['item' => $item])
            @empty
                <div class="di-empty">
                    <p style="margin: 0; font-weight: 600;">इस श्रेणी में अभी कोई समाचार उपलब्ध नहीं है।</p>
                </div>
            @endforelse

            @if($articles->hasPages())
                <div class="di-pagination" style="padding-top: 24px;">
                    {{ $articles->links() }}
                </div>
            @endif
        </section>

        @include('news.partials.trending-sidebar')
    </div>
@endsection
