@php
    $defaultImg = asset('images/default-news.jpg');
    $articleUrl = route('news.show', $item->slug);
    $sourceHost = $item->source_url ? parse_url($item->source_url, PHP_URL_HOST) : null;
    $sourceHost = $sourceHost ? preg_replace('/^www\./i', '', $sourceHost) : null;
@endphp

<article class="di-article-row">
    <a href="{{ $articleUrl }}" class="di-thumb-link" aria-hidden="true" tabindex="-1">
        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="di-thumb" loading="lazy" decoding="async"
            onerror="this.onerror=null; this.src='{{ $defaultImg }}';">
    </a>

    <div class="di-article-body">
        <div class="di-meta">
            @if($item->category)
                <span class="di-badge di-badge-cat">{{ $item->category->name }}</span>
            @endif
            @if($item->district)
                <span class="di-badge">{{ $item->district->name }}</span>
            @elseif($item->author_name)
                <span class="di-badge">{{ $item->author_name }}</span>
            @endif
            @if($item->published_at)
                <span class="di-badge">{{ $item->published_at->format('d M Y') }}</span>
            @endif
        </div>

        <a href="{{ $articleUrl }}" class="di-headline">{{ $item->title }}</a>

        <div class="di-row-footer">
            <span class="di-source">
                @if($sourceHost)
                    {{ $sourceHost }}
                @elseif($item->author_name)
                    {{ $item->author_name }}
                @else
                    छत्तीसगढ़ न्यूज़ एक्सप्रेस
                @endif
            </span>

            <div style="display: inline-flex; align-items: center; gap: 6px;">
                @if($item->source_url)
                    <a href="{{ $item->source_url }}" target="_blank" rel="noopener noreferrer" class="di-action-btn" title="मूल स्रोत खोलें">
                        <span>मूल स्रोत</span>
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7M7 7h10v10"></path>
                        </svg>
                    </a>
                @endif
                <button type="button" class="di-action-btn"
                    onclick="shareArticle(@js($item->title), @js($articleUrl))"
                    aria-label="साझा करें">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="18" cy="5" r="3"></circle>
                        <circle cx="6" cy="12" r="3"></circle>
                        <circle cx="18" cy="19" r="3"></circle>
                        <path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98"></path>
                    </svg>
                    <span>साझा करें</span>
                </button>
            </div>
        </div>
    </div>
</article>
