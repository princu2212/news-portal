@extends('layouts.admin')

@section('title', 'डैशबोर्ड | छत्तीसगढ़ न्यूज़ एक्सप्रेस एडमिन')
@section('page_title', 'समाचार प्रबंधन')
@section('page_subtitle', 'कुल ' . number_format($articles->total()) . ' समाचार' . (!empty($lastSyncedAt) ? ' · पिछला RSS सिंक ' . $lastSyncedAt : ''))

@section('page_actions')
    <a href="{{ route('admin.news.create') }}" class="di-primary-btn">+ नई खबर लिखें</a>
@endsection

@section('content')
<div style="display: flex; flex-direction: column; gap: 18px;">

    <!-- Minimal Stats Strip -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="di-admin-stat">
            <div class="di-admin-stat-label">कुल समाचार</div>
            <div class="di-admin-stat-value">{{ number_format($stats['total_articles']) }}</div>
        </div>
        <div class="di-admin-stat">
            <div class="di-admin-stat-label">आज के समाचार</div>
            <div class="di-admin-stat-value">{{ number_format($stats['today_articles']) }}</div>
        </div>
        <div class="di-admin-stat">
            <div class="di-admin-stat-label">कुल व्यूज़</div>
            <div class="di-admin-stat-value">{{ number_format($stats['total_views']) }}</div>
        </div>
        <a href="{{ route('admin.dashboard', ['is_featured' => 1]) }}" class="di-admin-stat" style="text-decoration: none; display: block;">
            <div class="di-admin-stat-label">पिन की गई</div>
            <div class="di-admin-stat-value">{{ number_format($stats['featured_count']) }}</div>
        </a>
    </div>

    <!-- Minimal Filter Row -->
    <form action="{{ route('admin.dashboard') }}" method="GET"
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-center">
        <div class="lg:col-span-4">
            <input type="search" name="search" value="{{ request('search') }}"
                placeholder="शीर्षक या रिपोर्टर खोजें..."
                class="di-admin-input">
        </div>

        <div class="lg:col-span-2">
            <select name="category_id" class="di-admin-select">
                <option value="">सभी श्रेणियां</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <select name="district_id" class="di-admin-select">
                <option value="">सभी ज़िले</option>
                @foreach($districts as $dist)
                    <option value="{{ $dist->id }}" {{ request('district_id') == $dist->id ? 'selected' : '' }}>
                        {{ $dist->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <select name="is_featured" class="di-admin-select" aria-label="पिन स्थिति">
                <option value="">सभी स्थिति</option>
                <option value="1" {{ request('is_featured') === '1' ? 'selected' : '' }}>पिन की गई</option>
                <option value="0" {{ request('is_featured') === '0' ? 'selected' : '' }}>बिना पिन</option>
            </select>
        </div>

        <div class="lg:col-span-2" style="display: flex; gap: 6px;">
            <button type="submit" class="di-search-btn" style="flex: 1; height: 38px; border-radius: 8px; padding: 0 12px;">
                फ़िल्टर
            </button>
            @if(request()->hasAny(['search', 'category_id', 'district_id', 'is_breaking', 'is_featured']))
                <a href="{{ route('admin.dashboard') }}" class="di-pill-btn" style="border-radius: 8px; padding: 0 10px;" title="हटाएं">×</a>
            @endif
        </div>
    </form>

    <!-- Minimal News Table -->
    <div class="di-admin-card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="di-admin-table">
                <thead>
                    <tr>
                        <th style="width: 72px;">फ़ोटो</th>
                        <th>शीर्षक</th>
                        <th style="width: 150px;">श्रेणी / ज़िला</th>
                        <th style="width: 80px; text-align: center;">व्यूज़</th>
                        <th style="width: 190px; text-align: right;">कार्य</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                    style="width: 58px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid var(--di-border); display: block;"
                                    onerror="this.onerror=null; this.src='{{ asset('images/default-news.svg') }}';">
                            </td>

                            <td>
                                <a href="{{ route('admin.news.edit', $article->id) }}"
                                    style="color: var(--di-text); font-weight: 700; font-size: 13.5px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-decoration: none;">
                                    {{ $article->title }}
                                </a>
                                <div style="margin-top: 3px; font-size: 11.5px; color: var(--di-muted);">
                                    {{ $article->published_at ? $article->published_at->format('d M Y, h:i A') : 'तत्काल' }}
                                    @if($article->author_name)
                                        · {{ $article->author_name }}
                                    @endif
                                </div>
                            </td>

                            <td style="white-space: nowrap;">
                                <span class="di-badge di-badge-cat">{{ $article->category->name ?? 'सामान्य' }}</span>
                                @if($article->district)
                                    <div style="margin-top: 4px; font-size: 11.5px; color: var(--di-muted);">{{ $article->district->name }}</div>
                                @endif
                            </td>

                            <td style="text-align: center; font-variant-numeric: tabular-nums; color: var(--di-muted); font-weight: 600;">
                                {{ number_format($article->views) }}
                            </td>

                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                    <form action="{{ route('admin.news.toggle-featured', $article->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="di-action-btn {{ $article->is_featured ? 'is-saved' : '' }}" title="ऊपर पिन करें">
                                            {{ $article->is_featured ? 'पिन है' : 'पिन' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('news.show', $article->slug) }}" target="_blank" class="di-action-btn">देखें</a>
                                    <a href="{{ route('admin.news.edit', $article->id) }}" class="di-action-btn">संपादित</a>
                                    <form action="{{ route('admin.news.destroy', $article->id) }}" method="POST"
                                        onsubmit="return confirm('इस समाचार को स्थायी रूप से हटाएं?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="di-action-btn di-btn-danger">हटाएं</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 48px 16px; color: var(--di-muted);">
                                कोई समाचार नहीं मिला।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="di-pagination" style="padding: 14px 16px; border-top: 1px solid var(--di-border);">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
