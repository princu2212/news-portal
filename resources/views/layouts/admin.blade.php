<!DOCTYPE html>
<html lang="hi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'एडमिन | छत्तीसगढ़ न्यूज़ एक्सप्रेस')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            const stored = localStorage.getItem('cgnews-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="di-body">

    <main class="di-page">
        <!-- Minimal Single-Row Admin Header -->
        <header class="di-header" style="flex-wrap: wrap;">
            <a href="{{ route('admin.dashboard') }}" class="di-brand-link" style="flex-direction: row; align-items: center; gap: 10px;">
                <span class="di-brand-title" style="font-size: 22px;">छत्तीसगढ़ न्यूज़<span class="di-brand-dot">.</span></span>
                <span class="di-badge di-badge-cat">एडमिन</span>
            </a>

            <nav class="di-admin-nav" aria-label="एडमिन नेविगेशन">
                <a href="{{ route('admin.dashboard') }}"
                    class="di-pill-btn {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.news.index') ? 'di-admin-pill-active' : '' }}">
                    डैशबोर्ड
                </a>
                <a href="{{ route('admin.news.create') }}"
                    class="di-pill-btn {{ request()->routeIs('admin.news.create') ? 'di-admin-pill-active' : '' }}">
                    + नई खबर
                </a>
                <a href="{{ route('admin.taxonomy.index') }}"
                    class="di-pill-btn {{ request()->routeIs('admin.taxonomy.*') ? 'di-admin-pill-active' : '' }}">
                    श्रेणियां व ज़िले
                </a>
                <a href="{{ route('admin.maintenance.index') }}"
                    class="di-pill-btn {{ request()->routeIs('admin.maintenance.*') ? 'di-admin-pill-active' : '' }}">
                    रखरखाव
                </a>

                <form action="{{ route('admin.sync-rss') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="di-pill-btn"
                        onclick="return confirm('सभी RSS स्रोतों से ताज़ा समाचार सिंक करें?');">
                        RSS सिंक
                    </button>
                </form>

                <a href="{{ route('news.index') }}" target="_blank" class="di-pill-btn">साइट देखें</a>

                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="di-pill-btn di-btn-danger">लॉगआउट</button>
                </form>

                <button type="button" id="themeToggleBtn" class="di-icon-btn" aria-label="डार्क/लाइट मोड बदलें" title="डार्क/लाइट मोड बदलें">
                    <svg class="di-sun-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                    </svg>
                    <svg class="di-moon-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                    </svg>
                </button>
            </nav>
        </header>

        <!-- Page Heading -->
        <div class="di-feed-heading" style="margin-bottom: 18px;">
            <div>
                <h1 style="font-size: 20px; font-weight: 800; margin: 0;">@yield('page_title', 'डैशबोर्ड')</h1>
                @hasSection('page_subtitle')
                    <p style="margin: 2px 0 0; font-size: 12.5px; color: var(--di-muted);">@yield('page_subtitle')</p>
                @endif
            </div>
            @yield('page_actions')
        </div>

        <!-- Flash Notifications -->
        @if(session('success'))
            <div class="di-admin-alert di-admin-alert-success">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: inherit; cursor: pointer; font-weight: 700;">×</button>
            </div>
        @endif

        @if(session('error'))
            <div class="di-admin-alert di-admin-alert-error">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: inherit; cursor: pointer; font-weight: 700;">×</button>
            </div>
        @endif

        @if($errors->any())
            <div class="di-admin-alert di-admin-alert-error" style="flex-direction: column; gap: 4px;">
                <strong style="font-size: 12.5px;">कृपया निम्नलिखित त्रुटियां ठीक करें:</strong>
                <ul style="margin: 0; padding-left: 18px; font-size: 12.5px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        const themeBtn = document.getElementById('themeToggleBtn');
        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('cgnews-theme', isDark ? 'dark' : 'light');
            });
        }
    </script>
    @yield('scripts')
</body>

</html>
