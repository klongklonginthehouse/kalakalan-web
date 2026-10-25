<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title')@else{{ $title ?? 'Kalakalan trade what you don\'t need' }}@endif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Space+Grotesk:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kraft: '#EFE8D8',
                        card: '#FAF6EE',
                        ink: '#1A1A1A',
                        inksoft: '#665C4F',
                        line: '#D2C7B7',
                        leaf: '#2E5B44',
                        marigold: '#DE9A2E',
                        rust: '#C04A26',
                    },
                    fontFamily: {
                        display: ['"Space Grotesk"', 'sans-serif'],
                        body: ['"IBM Plex Sans"', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #EFE8D8;
            color: #1A1A1A;
            font-family: 'IBM Plex Sans', sans-serif;
        }
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }
        :focus-visible {
            outline: 2px solid #2E5B44;
            outline-offset: 2px;
        }
    </style>
    @vite('resources/css/app.css')
</head>
<body class="page-enter bg-kraft text-ink font-body min-h-screen flex flex-col antialiased selection:bg-marigold selection:text-ink">

    <header class="border-b border-ink px-6 py-4 flex flex-wrap items-center justify-between gap-y-3 bg-kraft sticky top-0 z-30">
        <a href="{{ route('listings.index') }}" class="flex flex-col group brand-logo">
            <span class="font-display font-extrabold text-2xl tracking-wide uppercase text-ink leading-none">KALAKALAN</span>
            <span class="text-[9px] font-bold tracking-[0.22em] text-inksoft uppercase mt-1">TRADE WHAT YOU DON'T NEED</span>
        </a>

        <nav class="order-3 w-full flex md:order-none md:w-auto items-center gap-6 md:gap-7 text-xs sm:text-sm font-medium overflow-x-auto">
            <a href="{{ route('listings.index') }}" 
               @if (request()->routeIs('listings.index')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('listings.index') ? 'border-b-2 border-leaf pb-0.5 text-ink font-semibold' : 'text-ink/80 hover:text-ink pb-0.5 border-b-2 border-transparent' }}">
                Marketplace
            </a>
            <a href="{{ route('how-it-works') }}" 
               @if (request()->routeIs('how-it-works')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('how-it-works') ? 'border-b-2 border-leaf pb-0.5 text-ink font-semibold' : 'text-ink/80 hover:text-ink pb-0.5 border-b-2 border-transparent' }}">
                How it Works
            </a>
            <a href="{{ route('about') }}" 
               @if (request()->routeIs('about')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('about') ? 'border-b-2 border-leaf pb-0.5 text-ink font-semibold' : 'text-ink/80 hover:text-ink pb-0.5 border-b-2 border-transparent' }}">
                About Us
            </a>
            @auth
                @can('admin')
                    <a href="{{ route('admin.dashboard') }}" 
                       @if (request()->routeIs('admin.*')) aria-current="page" @endif
                       class="nav-link {{ request()->routeIs('admin.*') ? 'border-b-2 border-leaf pb-0.5 text-ink font-semibold' : 'text-ink/80 hover:text-ink pb-0.5 border-b-2 border-transparent' }}">
                        Admin Panel
                    </a>
                @endcan
            @endauth
        </nav>

        <div class="flex items-center gap-4 text-sm">
            @auth
                @can('admin')
                    <div class="flex items-center gap-3">
                        <span class="bg-marigold text-ink font-bold text-xs uppercase px-2.5 py-1 border border-ink tracking-wider">ADMIN</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline" id="logout-form-admin">
                            @csrf
                            <button type="submit" class="btn-interactive text-sm font-medium text-ink hover:underline">Logout</button>
                        </form>
                    </div>
                @else
                    <span class="hidden sm:inline text-ink font-medium">
                        {{ auth()->user()->name }}
                        <span class="text-xs text-inksoft">({{ auth()->user()->roleLabel() }}{{ auth()->user()->is_verified ? ' ✓' : '' }})</span>
                    </span>
                    <a href="{{ route('listings.create') }}" class="btn-interactive btn-primary px-4 py-2 bg-leaf text-white font-semibold text-xs uppercase tracking-wider border border-ink">
                        Post something
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline" id="logout-form">
                        @csrf
                        <button type="submit" class="btn-interactive text-sm font-medium text-ink hover:underline">Log out</button>
                    </form>
                @endcan
            @else
                <a href="{{ route('login') }}" 
                   @if (request()->routeIs('login')) aria-current="page" @endif
                   class="{{ request()->routeIs('login') ? 'btn-interactive btn-primary px-4 py-2 bg-ink text-white font-semibold text-xs uppercase tracking-wider border border-ink' : 'btn-interactive text-sm font-medium text-ink hover:underline' }}">
                    Log in
                </a>
                <a href="{{ route('register') }}" 
                   @if (request()->routeIs('register')) aria-current="page" @endif
                   class="{{ request()->routeIs('register') ? 'btn-interactive btn-primary px-4 py-2 bg-ink text-white font-semibold text-xs uppercase tracking-wider border border-ink' : 'btn-interactive text-sm font-medium text-ink hover:underline' }}">
                    Sign up
                </a>
            @endauth
        </div>
    </header>

    @if (session('status'))
        <div class="max-w-6xl mx-auto w-full px-6 mt-4">
            <div role="status" id="notice-notification" class="notification-enter px-4 py-3 border border-leaf bg-white text-sm font-medium text-ink shadow-sm flex items-center justify-between">
                <span>{{ session('status') }}</span>
                <span class="text-xs text-leaf font-bold uppercase tracking-wider">Notice</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-6xl mx-auto w-full px-6 mt-4">
            <div role="alert" id="error-notification" class="notification-enter px-4 py-3 border border-rust bg-white text-sm font-medium text-ink shadow-sm flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <span class="text-xs text-rust font-bold uppercase tracking-wider">Error</span>
            </div>
        </div>
    @endif

    <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="border-t border-ink bg-kraft px-6 py-6 mt-auto">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 text-xs text-ink">
                <span class="bg-marigold text-ink font-bold text-[11px] uppercase px-2.5 py-0.5 border border-ink tracking-wider shrink-0 w-fit">PAALALA</span>
                <p class="text-inksoft leading-relaxed">Meet in a public spot and check an item's condition before you take it. Kalakalan just connects neighbors, it doesn't verify what's listed.</p>
            </div>
            <div class="border-t border-dashed border-[#C5BCAE] my-4"></div>
            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-inksoft gap-2">
                <div>© 2026 Kalakalan Marketplace. Pilipinas.</div>
                <div>Built for local community material reuse & zero waste.</div>
            </div>
        </div>
    </footer>

    @if (session('status') || session('error'))
    <script>
        // Animate out notifications after 5 seconds
        setTimeout(() => {
            ['notice-notification', 'error-notification'].forEach(id => {
                const notification = document.getElementById(id);
                if (notification) {
                    notification.classList.remove('notification-enter');
                    notification.classList.add('notification-exit');
                    setTimeout(() => {
                        notification.remove();
                    }, 200);
                }
            });
        }, 5000);

        // Add loading state to logout forms
        document.querySelectorAll('form[action="{{ route('logout') }}"]').forEach(form => {
            form.addEventListener('submit', (e) => {
                const btn = form.querySelector('button[type="submit"]');
                if (btn && !btn.classList.contains('btn-loading')) {
                    btn.classList.add('btn-loading');
                    btn.disabled = true;
                }
            });
        });
    </script>
    @endif
</body>
</html>
