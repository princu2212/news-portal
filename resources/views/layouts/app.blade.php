<!DOCTYPE html>
<html lang="hi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'छत्तीसगढ़ न्यूज़ एक्सप्रेस | तेज़ और सरल समाचार')</title>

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
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="di-pill-btn">डैशबोर्ड</a>
                    <a href="{{ route('admin.news.create') }}" class="di-pill-btn hidden sm:inline-flex">+ लिखें</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="di-pill-btn" title="लॉगआउट">लॉगआउट</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="di-pill-btn">लॉगिन</a>
                @endauth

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

        <!-- Category Pills + District Select -->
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

            @if(isset($navDistricts) && $navDistricts->count() > 0)
                <select class="di-district-select" aria-label="जिला चुनें"
                    onchange="if (this.value) { window.location.href = this.value; } else { window.location.href = '{{ route('news.index') }}'; }">
                    <option value="">सभी जिले</option>
                    @foreach($navDistricts as $dist)
                        <option value="{{ route('news.district', $dist->slug) }}" {{ isset($district) && $district->id === $dist->id ? 'selected' : '' }}>
                            {{ $dist->name }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>

        <!-- Clean Pill Search Bar -->
        <form action="{{ route('news.search') }}" method="GET" class="di-search-bar" role="search">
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

        // Minimal Hindi date & time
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
    </script>
</body>

</html>