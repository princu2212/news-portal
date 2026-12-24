@php
    $defaultImg = asset('images/default-news.svg');
    $articleUrl = route('news.show', $item->slug);
    $sourceHost = $item->source_url ? parse_url($item->source_url, PHP_URL_HOST) : null;
    $sourceHost = $sourceHost ? preg_replace('/^www\./i', '', $sourceHost) : null;
    $saveMeta = trim(($item->category?->name ?? '') . ($item->relative_time ? ' · ' . $item->relative_time : ''));
@endphp

<article class="di-article-row">
    <a href="{{ $articleUrl }}" class="di-thumb-link" aria-hidden="true" tabindex="-1">
        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="di-thumb" loading="lazy" decoding="async"
            onerror="this.onerror=null; this.src='{{ $defaultImg }}';">
    </a>

    <div class="di-article-body">
        <div class="di-meta">
            @if($item->is_featured)
                <span class="di-badge di-badge-pin">पिन</span>
            @endif
            @if($item->category)
                <span class="di-badge di-badge-cat">{{ $item->category->name }}</span>
            @endif
            @if($item->district)
                <span class="di-badge">{{ $item->district->name }}</span>
            @endif
            @if($item->relative_time)
                <span class="di-badge">{{ $item->relative_time }}</span>
            @endif
        </div>

        <a href="{{ $articleUrl }}" class="di-headline">{{ $item->title }}</a>

        <div class="di-row-footer">
            <span class="di-source">
                @if($item->author_name)
                    {{ $item->author_name }}
                @elseif($sourceHost)
                    {{ $sourceHost }}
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

                <button type="button" class="di-action-btn" data-save-btn
                    data-id="{{ $item->id }}"
                    data-title="{{ $item->title }}"
                    data-url="{{ $articleUrl }}"
                    data-meta="{{ $saveMeta }}"
                    onclick="toggleSaveArticle(this)"
                    aria-pressed="false"
                    aria-label="बाद के लिए सेव करें">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                    </svg>
                    <span data-save-label>सेव</span>
                </button>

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
