@extends('layouts.app')

@section('title', 'खोज: ' . $query . ' | छत्तीसगढ़ न्यूज़ एक्सप्रेस')

@section('content')
    <div class="di-feed-heading">
        <h1>खोज: “{{ $query }}”</h1>
        @if($articles->count() > 0)
            <span class="di-feed-count">{{ $articles->total() }} परिणाम</span>
        @endif
    </div>

    <div class="di-feed-shell" style="margin-top: 0;">
        <section class="di-feed" style="border-top: none;" aria-label="खोज परिणाम">
            @forelse($articles as $item)
                @include('news.partials.article-row', ['item' => $item])
            @empty
                <div class="di-empty">
                    <p style="margin: 0 0 12px; font-weight: 600;">“{{ $query }}” के लिए कोई समाचार नहीं मिला।</p>
                    <a href="{{ route('news.index') }}" class="di-primary-btn">सभी ख़बरें देखें</a>
                </div>
            @endforelse

            @if($articles instanceof \Illuminate\Pagination\LengthAwarePaginator && $articles->hasPages())
                <div class="di-pagination" style="padding-top: 24px;">
                    {{ $articles->links() }}
                </div>
            @endif
        </section>

        @include('news.partials.trending-sidebar')
    </div>
@endsection
