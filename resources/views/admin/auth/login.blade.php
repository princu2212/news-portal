<!DOCTYPE html>
<html lang="hi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>एडमिन लॉगिन | छत्तीसगढ़ न्यूज़ एक्सप्रेस</title>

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

<body class="di-body" style="display: flex; align-items: center; justify-content: center; padding: 24px 16px;">
    <div style="width: 100%; max-width: 400px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <a href="{{ route('news.index') }}" class="di-brand-link" style="align-items: center;">
                <span class="di-brand-title" style="font-size: 26px;">छत्तीसगढ़ न्यूज़<span class="di-brand-dot">.</span></span>
                <span class="di-brand-sub" style="display: block; margin-top: 4px;">एडमिन लॉगिन</span>
            </a>
        </div>

        <div class="di-admin-card" style="padding: 28px 24px;">
            @if(session('info'))
                <div class="di-admin-alert" style="margin-bottom: 16px; color: var(--di-focus);">
                    {{ session('info') }}
                </div>
            @endif

            @if($errors->any())
                <div class="di-admin-alert di-admin-alert-error" style="flex-direction: column; gap: 4px; margin-bottom: 16px;">
                    @foreach($errors->all() as $error)
                        <span>{{ $error }}</span>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
                @csrf

                <div>
                    <label for="email" class="di-admin-label">ईमेल</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                        value="{{ old('email', 'editor@cgnewsexpress.com') }}"
                        placeholder="admin@cgnewsexpress.com"
                        class="di-admin-input">
                </div>

                <div>
                    <label for="password" class="di-admin-label">पासवर्ड</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        value="password123"
                        placeholder="••••••••"
                        class="di-admin-input">
                </div>

                <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; color: var(--di-muted); cursor: pointer;">
                    <input id="remember" name="remember" type="checkbox" checked>
                    <span>मुझे याद रखें</span>
                </label>

                <button type="submit" class="di-primary-btn" style="justify-content: center; width: 100%; border: none; cursor: pointer;">
                    लॉगिन करें
                </button>
            </form>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--di-border); display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 11.5px; color: var(--di-muted);">
                <span style="font-family: ui-monospace, monospace; line-height: 1.5;">
                    editor@cgnewsexpress.com<br>password123
                </span>
                <button type="button" onclick="fillDemo()" class="di-action-btn">ऑटो-फिल</button>
            </div>
        </div>

        <div style="text-align: center; margin-top: 18px;">
            <a href="{{ route('news.index') }}" style="font-size: 12.5px; color: var(--di-muted); text-decoration: none;">
                &larr; मुख्य पृष्ठ पर लौटें
            </a>
        </div>
    </div>

    <script>
        function fillDemo() {
            document.getElementById('email').value = 'editor@cgnewsexpress.com';
            document.getElementById('password').value = 'password123';
        }
    </script>
</body>

</html>
