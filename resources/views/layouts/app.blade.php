<!DOCTYPE html>
<html lang="hi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'छत्तीसगढ़ न्यूज़ एक्सप्रेस | तेज़ और सरल समाचार')</title>
    <meta name="description"
        content="@yield('meta_description', 'छत्तीसगढ़ की ताज़ा, सरल और निष्पक्ष ख़बरें एक साफ़ और तेज़ न्यूज़ इंडेक्स में।')">
    <meta name="theme-color" content="#0f172a">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph / WhatsApp / Social Previews -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="छत्तीसगढ़ न्यूज़ एक्सप्रेस">
    <meta property="og:title" content="@yield('og_title', 'छत्तीसगढ़ न्यूज़ एक्सप्रेस | तेज़ और सरल समाचार')">
    <meta property="og:description"
        content="@yield('meta_description', 'छत्तीसगढ़ की ताज़ा, सरल और निष्पक्ष ख़बरें एक साफ़ और तेज़ न्यूज़ इंडेक्स में।')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/default-news.svg'))">
    <meta property="og:locale" content="hi_IN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'छत्तीसगढ़ न्यूज़ एक्सप्रेस | तेज़ और सरल समाचार')">
    <meta name="twitter:description"
        content="@yield('meta_description', 'छत्तीसगढ़ की ताज़ा, सरल और निष्पक्ष ख़बरें एक साफ़ और तेज़ न्यूज़ इंडेक्स में।')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/default-news.svg'))">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="/images/icon.svg">
    <link rel="apple-touch-icon" sizes="192x192" href="/images/icon-192.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="CG न्यूज़">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Initialize theme before render to avoid flicker -->
    <script>
        (function () {
            const stored = localStorage.getItem('cgnews-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => { });
            });
        }
    </script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="di-body">

    <!-- Minimal Top Strip -->
    <div class="di-top-strip">
        <div class="di-top-strip-inner">
            <span class="di-top-region">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <span>छत्तीसगढ़</span>
                @if(!empty($lastSyncedAt))
                    <span class="hidden sm:inline" style="font-weight: 500; color: var(--di-muted);">· अपडेट
                        {{ $lastSyncedAt }}</span>
                @endif
            </span>
            <span class="di-top-time" id="live-datetime"></span>
        </div>
    </div>

    <main class="di-page">
        <!-- Minimal Header -->
        <header class="di-header">
            <a href="{{ route('news.index') }}" class="di-brand-link">
                <span class="di-brand-title">छत्तीसगढ़ न्यूज़<span class="di-brand-dot">.</span></span>
                <span class="di-brand-sub">सरल, तेज़ और साफ़ समाचार इंडेक्स</span>
            </a>

            <div class="di-header-actions">
                <button type="button" id="savedOpenBtn" class="di-pill-btn" aria-label="सेव की गई ख़बरें">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                    </svg>
                    <span class="hidden sm:inline">सेव</span>
                    <span id="savedCountBadge" class="di-saved-count hidden">0</span>
                </button>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="di-pill-btn">डैशबोर्ड</a>
                    <a href="{{ route('admin.news.create') }}" class="di-pill-btn hidden sm:inline-flex">+ लिखें</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="di-pill-btn hidden sm:inline-flex" title="लॉगआउट">लॉगआउट</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="di-pill-btn">लॉगिन</a>
                @endauth

                <button type="button" id="installPwaBtn" class="di-icon-btn" aria-label="ऐप इंस्टॉल करें"
                    title="ऐप इंस्टॉल करें">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                </button>

                <button type="button" id="themeToggleBtn" class="di-icon-btn" aria-label="डार्क/लाइट मोड बदलें"
                    title="डार्क/लाइट मोड बदलें">
                    <svg class="di-sun-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path
                            d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41">
                        </path>
                    </svg>
                    <svg class="di-moon-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                    </svg>
                </button>
            </div>
        </header>

        <!-- Category Pills + District & Source Selects -->
        <div class="di-filter-row">
            <nav class="di-category-bar" aria-label="श्रेणी फ़िल्टर">
                <a href="{{ route('news.index') }}"
                    class="di-category-pill {{ request()->routeIs('news.index') ? 'is-active' : '' }}">
                    सभी
                </a>
                @if(isset($navCategories))
                    @foreach($navCategories as $cat)
                        <a href="{{ route('news.category', $cat->slug) }}"
                            class="di-category-pill {{ isset($category) && $category->id === $cat->id ? 'is-active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                @endif
            </nav>

            <div class="di-filter-selects">
                {{-- @if(isset($navDistricts) && $navDistricts->count() > 0)
                <select class="di-district-select" aria-label="जिला चुनें" style="width: 150px;"
                    onchange="if (this.value) { window.location.href = this.value; } else { window.location.href = '{{ route('news.index') }}'; }">
                    <option value="">सभी जिले</option>
                    @foreach($navDistricts as $dist)
                    <option value="{{ route('news.district', $dist->slug) }}" {{ isset($district) && $district->id ===
                        $dist->id ? 'selected' : '' }}>
                        {{ $dist->name }}
                    </option>
                    @endforeach
                </select>
                @endif --}}

                @if(isset($navSources) && $navSources->count() > 0)
                    <select class="di-district-select" aria-label="स्रोत चुनें" style="width: 160px;"
                        onchange="applySourceFilter(this.value)">
                        <option value="">सभी स्रोत</option>
                        @foreach($navSources as $src)
                            <option value="{{ $src }}" {{ ($selectedSource ?? request('source')) === $src ? 'selected' : '' }}>
                                {{ $src }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>

        <!-- Clean Pill Search Bar -->
        <form action="{{ route('news.search') }}" method="GET" class="di-search-bar" role="search">
            @if(request('source'))
                <input type="hidden" name="source" value="{{ request('source') }}">
            @endif
            <div class="di-search-wrap">
                <svg class="di-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
                <input type="search" name="query" value="{{ request('query') }}" placeholder="हेडलाइन या विषय खोजें..."
                    class="di-search-input" required>
            </div>
            <button type="submit" class="di-search-btn">खोजें</button>
        </form>

        <!-- Page Content -->
        @yield('content')
    </main>

    <!-- Minimal Footer -->
    <footer class="di-footer">
        <div class="di-footer-inner">
            <div class="di-footer-grid">
                <div>
                    <div class="di-brand-title" style="font-size: 20px;">छत्तीसगढ़ न्यूज़<span
                            class="di-brand-dot">.</span></div>
                    <p
                        style="margin: 8px 0 0; font-size: 13px; color: var(--di-muted); max-width: 320px; line-height: 1.65;">
                        छत्तीसगढ़ की प्रमुख ख़बरें, बिना किसी शोर या अनावश्यक विज्ञापनों के, एक साफ़ और तेज़ सूची में।
                    </p>
                </div>

                <div>
                    <h3 class="di-footer-title">श्रेणियां</h3>
                    <ul class="di-footer-links">
                        <li><a href="{{ route('news.index') }}">सभी ख़बरें</a></li>
                        @if(isset($navCategories))
                            @foreach($navCategories->take(6) as $cat)
                                <li><a href="{{ route('news.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <div>
                    <h3 class="di-footer-title">लिंक्स</h3>
                    <ul class="di-footer-links">
                        <li><a href="{{ route('news.index') }}">मुख्य पृष्ठ</a></li>
                        <li><a href="{{ route('sitemap') }}">साइटमैप (XML)</a></li>
                        <li><a href="{{ route('login') }}">एडमिन लॉगिन</a></li>
                    </ul>
                </div>
            </div>

            <div class="di-footer-bottom">
                <span>© {{ date('Y') }} छत्तीसगढ़ न्यूज़ एक्सप्रेस</span>
                <span>निष्पक्ष एवं सरल समाचार पोर्टल</span>
            </div>
        </div>
    </footer>

    <!-- Saved Headlines Modal -->
    <div id="savedModalOverlay" class="di-modal-overlay" role="dialog" aria-modal="true"
        aria-labelledby="savedModalTitle">
        <div class="di-modal">
            <div class="di-modal-header">
                <h2 id="savedModalTitle" style="margin: 0; font-size: 16px; font-weight: 800; color: var(--di-text);">
                    सेव की गई ख़बरें</h2>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button type="button" id="savedClearBtn" class="di-action-btn di-btn-danger">सभी हटाएं</button>
                    <button type="button" id="savedCloseBtn" class="di-icon-btn" style="width: 32px; height: 32px;"
                        aria-label="बंद करें">×</button>
                </div>
            </div>
            <div class="di-modal-body" id="savedModalBody"></div>
        </div>
    </div>

    <!-- PWA Install Guide Modal (fallback for iOS / HTTP / browsers without native prompt) -->
    <div id="pwaModalOverlay" class="di-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="pwaModalTitle">
        <div class="di-modal" style="max-width: 420px;">
            <div class="di-modal-header">
                <h2 id="pwaModalTitle" style="margin: 0; font-size: 16px; font-weight: 800; color: var(--di-text);">ऐप
                    इंस्टॉल करें</h2>
                <button type="button" id="pwaCloseBtn" class="di-icon-btn" style="width: 32px; height: 32px;"
                    aria-label="बंद करें">×</button>
            </div>
            <div class="di-modal-body" id="pwaModalBody"
                style="font-size: 13.5px; color: var(--di-text); line-height: 1.7;"></div>
        </div>
    </div>

    <!-- Move to Top Button -->
    <button type="button" id="moveToTopBtn" class="di-move-top" aria-label="ऊपर जाएं">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="m18 15-6-6-6 6"></path>
        </svg>
        <span>ऊपर</span>
    </button>

    <!-- Toast Notification -->
    <div id="diToast" class="di-toast" role="status" aria-live="polite"></div>

    <script>
        // Theme toggle
        const themeBtn = document.getElementById('themeToggleBtn');
        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('cgnews-theme', isDark ? 'dark' : 'light');
            });
        }

        // Source filter helper
        function applySourceFilter(source) {
            const url = new URL(window.location.href);
            url.searchParams.delete('page');
            if (source) {
                url.searchParams.set('source', source);
            } else {
                url.searchParams.delete('source');
            }
            window.location.href = url.toString();
        }

        // Live Hindi date & time
        function updateDateTime() {
            const el = document.getElementById('live-datetime');
            if (!el) return;
            const now = new Date();
            const dateStr = now.toLocaleDateString('hi-IN', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            const timeStr = now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            el.textContent = dateStr + ' · ' + timeStr;
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);

        // Move to top visibility
        const moveTopBtn = document.getElementById('moveToTopBtn');
        if (moveTopBtn) {
            window.addEventListener('scroll', function () {
                moveTopBtn.classList.toggle('is-visible', window.scrollY > 320);
            }, { passive: true });
            moveTopBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Subtle toast helper
        let toastTimer;
        function showToast(msg) {
            const toast = document.getElementById('diToast');
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.add('is-visible');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2200);
        }

        // Minimal share helper
        function shareArticle(title, url) {
            if (navigator.share) {
                navigator.share({ title: title, url: url }).catch(() => { });
                return;
            }
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url)
                    .then(() => showToast('लिंक कॉपी हो गया'))
                    .catch(() => showToast('लिंक कॉपी नहीं हो सका'));
            }
        }

        // Saved / Bookmarked headlines (localStorage)
        const SAVED_KEY = 'cgnews_saved_articles';

        function getSavedArticles() {
            try {
                return JSON.parse(localStorage.getItem(SAVED_KEY) || '[]');
            } catch {
                return [];
            }
        }

        function setSavedArticles(list) {
            localStorage.setItem(SAVED_KEY, JSON.stringify(list));
            syncSavedUI();
        }

        function toggleSaveArticle(btn) {
            const id = String(btn.dataset.id);
            const title = btn.dataset.title || '';
            const url = btn.dataset.url || '';
            const meta = btn.dataset.meta || '';
            let list = getSavedArticles();
            const exists = list.some(item => String(item.id) === id);

            if (exists) {
                list = list.filter(item => String(item.id) !== id);
                showToast('सेव सूची से हटाया गया');
            } else {
                list.unshift({ id, title, url, meta });
                showToast('खबर सेव हो गई');
            }
            setSavedArticles(list);
        }

        function removeSavedArticle(id) {
            const list = getSavedArticles().filter(item => String(item.id) !== String(id));
            setSavedArticles(list);
            renderSavedModal();
        }

        function syncSavedUI() {
            const list = getSavedArticles();
            const ids = new Set(list.map(item => String(item.id)));
            const badge = document.getElementById('savedCountBadge');
            if (badge) {
                badge.textContent = list.length;
                badge.classList.toggle('hidden', list.length === 0);
            }
            document.querySelectorAll('[data-save-btn]').forEach(btn => {
                const isSaved = ids.has(String(btn.dataset.id));
                btn.classList.toggle('is-saved', isSaved);
                btn.setAttribute('aria-pressed', isSaved ? 'true' : 'false');
                const label = btn.querySelector('[data-save-label]');
                if (label) label.textContent = isSaved ? 'सेव है' : 'सेव';
            });
        }

        function escapeHtmlText(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function renderSavedModal() {
            const body = document.getElementById('savedModalBody');
            if (!body) return;
            const list = getSavedArticles();
            if (list.length === 0) {
                body.innerHTML = '<p style="margin: 0; padding: 24px 0; text-align: center; font-size: 13.5px; color: var(--di-muted);">अभी कोई खबर सेव नहीं है। बाद में पढ़ने के लिए किसी भी खबर पर "सेव" दबाएं।</p>';
                return;
            }
            body.innerHTML = list.map(item => `
                <div class="di-saved-item">
                    <div style="min-width: 0;">
                        <a href="${escapeHtmlText(item.url)}" class="di-headline" style="font-size: 14.5px;">${escapeHtmlText(item.title)}</a>
                        ${item.meta ? `<div style="margin-top: 3px; font-size: 11.5px; color: var(--di-muted);">${escapeHtmlText(item.meta)}</div>` : ''}
                    </div>
                    <button type="button" class="di-action-btn di-btn-danger" onclick="removeSavedArticle('${escapeHtmlText(item.id)}')">हटाएं</button>
                </div>
            `).join('');
        }

        const savedOverlay = document.getElementById('savedModalOverlay');
        document.getElementById('savedOpenBtn')?.addEventListener('click', () => {
            renderSavedModal();
            savedOverlay?.classList.add('is-open');
        });
        document.getElementById('savedCloseBtn')?.addEventListener('click', () => savedOverlay?.classList.remove('is-open'));
        savedOverlay?.addEventListener('click', (e) => {
            if (e.target === savedOverlay) savedOverlay.classList.remove('is-open');
        });
        document.getElementById('savedClearBtn')?.addEventListener('click', () => {
            if (getSavedArticles().length === 0) return;
            setSavedArticles([]);
            renderSavedModal();
        });

        // AJAX Load More pagination
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('[data-load-more]');
            if (!btn) return;
            e.preventDefault();
            const nextUrl = btn.dataset.nextUrl;
            if (!nextUrl || btn.disabled) return;

            btn.disabled = true;
            const originalText = btn.textContent;
            btn.textContent = 'लोड हो रहा है...';

            try {
                const fetchUrl = new URL(nextUrl, window.location.origin);
                fetchUrl.searchParams.set('ajax', '1');
                const res = await fetch(fetchUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                const list = document.getElementById('articleFeedList');
                if (list && data.html) {
                    list.insertAdjacentHTML('beforeend', data.html);
                    syncSavedUI();
                }
                if (data.next_page_url) {
                    btn.dataset.nextUrl = data.next_page_url;
                    btn.href = data.next_page_url;
                    btn.textContent = originalText;
                    btn.disabled = false;
                } else {
                    btn.parentElement.innerHTML = '<span style="font-size: 13px; color: var(--di-muted);">आपने सभी ख़बरें देख ली हैं।</span>';
                }
            } catch {
                btn.textContent = originalText;
                btn.disabled = false;
                showToast('लोड करने में समस्या आई');
            }
        });

        syncSavedUI();

        // PWA Install button + fallback instructions
        let deferredInstallPrompt = null;
        const installBtn = document.getElementById('installPwaBtn');
        const pwaOverlay = document.getElementById('pwaModalOverlay');
        const pwaBody = document.getElementById('pwaModalBody');
        const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

        if (isStandalone && installBtn) {
            installBtn.style.display = 'none';
        }

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredInstallPrompt = e;
            if (installBtn && !isStandalone) {
                installBtn.style.display = 'inline-flex';
            }
        });

        window.addEventListener('appinstalled', () => {
            deferredInstallPrompt = null;
            if (installBtn) installBtn.style.display = 'none';
            showToast('ऐप इंस्टॉल हो गया');
        });

        if (installBtn) {
            installBtn.addEventListener('click', async () => {
                if (deferredInstallPrompt) {
                    deferredInstallPrompt.prompt();
                    try {
                        await deferredInstallPrompt.userChoice;
                    } catch { }
                    deferredInstallPrompt = null;
                    return;
                }

                // Fallback guide for iOS Safari / browsers without automatic prompt
                const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
                if (pwaBody) {
                    if (isIos) {
                        pwaBody.innerHTML = '<p style="margin: 0 0 8px;"><strong>iPhone / iPad पर इंस्टॉल करने के लिए:</strong></p><ol style="margin: 0; padding-left: 20px;"><li>Safari में नीचे <strong>Share</strong> बटन दबाएं।</li><li><strong>Add to Home Screen</strong> चुनें।</li><li>ऊपर दाईं ओर <strong>Add</strong> दबाएं।</li></ol>';
                    } else {
                        pwaBody.innerHTML = '<p style="margin: 0 0 8px;"><strong>Android / Chrome पर इंस्टॉल करने के लिए:</strong></p><ol style="margin: 0; padding-left: 20px;"><li>ब्राउज़र के ऊपर दाईं ओर <strong>⋮ (मेनू)</strong> दबाएं।</li><li><strong>Install app</strong> या <strong>Add to Home screen</strong> चुनें।</li></ol><p style="margin: 10px 0 0; font-size: 12px; color: var(--di-muted);">नोट: ऑटोमैटिक इंस्टॉल पॉपअप के लिए साइट को <strong>HTTPS</strong> पर चलाएं।</p>';
                    }
                }
                pwaOverlay?.classList.add('is-open');
            });
        }

        document.getElementById('pwaCloseBtn')?.addEventListener('click', () => pwaOverlay?.classList.remove('is-open'));
        pwaOverlay?.addEventListener('click', (e) => {
            if (e.target === pwaOverlay) pwaOverlay.classList.remove('is-open');
        });
    </script>
</body>

</html>