@extends('layouts.app')

@section('title', $article->title . ' | छत्तीसगढ़ न्यूज़ एक्सप्रेस')
@section('og_type', 'article')
@section('og_title', $article->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->summary ?: $article->content), 155))
@section('og_image', $article->image_url)

@section('content')
    @php
        $defaultImg = asset('images/default-news.svg');
        $sourceHost = $article->source_url ? parse_url($article->source_url, PHP_URL_HOST) : null;
        $sourceHost = $sourceHost ? preg_replace('/^www\./i', '', $sourceHost) : null;
        $saveMeta = trim(($article->category?->name ?? '') . ($article->relative_time ? ' · ' . $article->relative_time : ''));
    @endphp

    <div class="di-feed-shell di-article-detail">
        <div style="min-width: 0;">
            <nav class="di-breadcrumb no-print" aria-label="ब्रेडक्रम्ब">
                <a href="{{ route('news.index') }}">होम</a>
                <span>/</span>
                @if($article->category)
                    <a href="{{ route('news.category', $article->category->slug) }}">{{ $article->category->name }}</a>
                @endif
                @if($article->district)
                    <span>/</span>
                    <a href="{{ route('news.district', $article->district->slug) }}">{{ $article->district->name }}</a>
                @endif
            </nav>

            @auth
                <div class="no-print" style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 14px; margin-bottom: 14px; border: 1px solid var(--di-border); border-radius: 8px; background: var(--di-slate-soft); font-size: 12.5px;">
                    <span style="color: var(--di-muted); font-weight: 600;">एडमिन मोड</span>
                    <a href="{{ route('admin.news.edit', $article->id) }}" class="di-action-btn" style="color: var(--di-text);">संपादित करें</a>
                </div>
            @endauth

            <article class="di-article-card">
                <div class="di-meta">
                    @if($article->is_featured)
                        <span class="di-badge di-badge-pin">पिन</span>
                    @endif
                    @if($article->category)
                        <span class="di-badge di-badge-cat">{{ $article->category->name }}</span>
                    @endif
                    @if($article->district)
                        <span class="di-badge">{{ $article->district->name }}</span>
                    @endif
                    <span class="di-badge">{{ $article->views }} व्यूज़</span>
                </div>

                <h1 class="di-article-title">{{ $article->title }}</h1>

                <div class="di-article-byline">
                    <div>
                        <span>{{ $article->author_name ?: 'संपादकीय डेस्क' }}</span>
                        @if($article->relative_time)
                            <span> · {{ $article->relative_time }}</span>
                        @endif
                    </div>

                    <div class="no-print" style="display: inline-flex; align-items: center; gap: 6px;">
                        <button type="button" class="di-action-btn" data-save-btn
                            data-id="{{ $article->id }}"
                            data-title="{{ $article->title }}"
                            data-url="{{ route('news.show', $article->slug) }}"
                            data-meta="{{ $saveMeta }}"
                            onclick="toggleSaveArticle(this)"
                            aria-pressed="false">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                            </svg>
                            <span data-save-label>सेव</span>
                        </button>
                        <button type="button" class="di-action-btn"
                            onclick="shareArticle(@js($article->title), window.location.href)">
                            साझा करें
                        </button>
                        <button type="button" class="di-action-btn" onclick="window.print()">
                            प्रिंट
                        </button>
                    </div>
                </div>

                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="di-article-image"
                    onerror="this.onerror=null; this.src='{{ $defaultImg }}';">

                <div class="di-article-content">
                    @php
                        $limitedContent = \Illuminate\Support\Str::words($article->content, 200, '...');
                    @endphp
                    {!! nl2br(e($limitedContent)) !!}
                </div>

                @if($article->source_url)
                    <div class="di-source-box no-print">
                        <div>
                            <div style="font-size: 13.5px; font-weight: 700; color: var(--di-text);">मूल वेबसाइट पर पूरी खबर पढ़ें</div>
                            @if($sourceHost)
                                <div style="font-size: 12px; color: var(--di-muted); margin-top: 2px;">{{ $sourceHost }}</div>
                            @endif
                        </div>
                        <a href="{{ $article->source_url }}" target="_blank" rel="noopener noreferrer" class="di-primary-btn">
                            <span>मूल खबर खोलें</span>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 17 17 7M7 7h10v10"></path>
                            </svg>
                        </a>
                    </div>
                @endif

                @if($article->tags->count() > 0)
                    <div class="no-print" style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--di-border);">
                        @foreach($article->tags as $tag)
                            <a href="{{ route('news.search', ['query' => $tag->name]) }}" class="di-badge" style="text-decoration: none;">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>

            @if($relatedArticles->count() > 0)
                <section class="di-related-list no-print" aria-label="संबंधित समाचार">
                    <h2 class="di-side-title" style="margin-bottom: 6px;">संबंधित समाचार</h2>
                    @foreach($relatedArticles as $rel)
                        <div class="di-related-item">
                            <a href="{{ route('news.show', $rel->slug) }}" class="di-headline" style="font-size: 16px;">
                                {{ $rel->title }}
                            </a>
                            <div style="margin-top: 4px; font-size: 12px; color: var(--di-muted);">
                                {{ $rel->relative_time }}
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>

        @include('news.partials.trending-sidebar')
    </div>
@endsection
