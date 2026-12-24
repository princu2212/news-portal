<aside class="di-sidebar" aria-label="लोकप्रिय ख़बरें">
    <div class="di-side-panel">
        <h2 class="di-side-title">लोकप्रिय ख़बरें</h2>

        @if(isset($popularNews) && $popularNews->count() > 0)
            <ol class="di-trending-list">
                @foreach($popularNews as $pop)
                    <li class="di-trending-item">
                        <div>
                            <a href="{{ route('news.show', $pop->slug) }}" class="di-trending-link">{{ $pop->title }}</a>
                            <span class="di-trending-meta">
                                {{ $pop->category?->name ?? 'समाचार' }}
                                @if($pop->published_at)
                                    · {{ $pop->published_at->format('d M') }}
                                @endif
                                @if($pop->views > 0)
                                    · {{ $pop->views }} व्यूज़
                                @endif
                            </span>
                        </div>
                    </li>
                @endforeach
            </ol>
        @else
            <p style="margin: 0; font-size: 13px; color: var(--di-muted);">अभी कोई लोकप्रिय समाचार उपलब्ध नहीं है।</p>
        @endif
    </div>
</aside>
