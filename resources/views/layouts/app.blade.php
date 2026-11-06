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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2E5B44">
</head>
<body x-data="{ notificationsOpen: false }"
     class="page-enter bg-kraft text-ink font-body min-h-screen flex flex-col antialiased selection:bg-marigold selection:text-ink"
     @click.outside="notificationsOpen = false">

    <header class="border-b border-ink px-4 lg:px-6 py-4 flex flex-wrap items-center justify-between gap-y-3 bg-kraft sticky top-0 z-30">
        <a href="{{ route('listings.index') }}" class="flex flex-col group brand-logo">
            <span class="font-display font-extrabold text-2xl tracking-wide uppercase text-ink leading-none">KALAKALAN</span>
            <span class="text-[9px] font-bold tracking-[0.22em] text-inksoft uppercase mt-1">TRADE WHAT YOU DON'T NEED</span>
        </a>

        <nav class="order-3 w-full flex lg:order-none lg:w-auto items-center gap-6 md:gap-7 text-xs sm:text-sm font-medium overflow-x-auto">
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

        <div class="flex items-center gap-2 sm:gap-3 lg:gap-4 text-sm">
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
                    <a href="{{ route('profile') }}" class="whitespace-nowrap text-ink font-medium hover:underline">
                        {{ auth()->user()->name }}
                        <span class="text-xs text-inksoft">({{ auth()->user()->roleLabel() }}{{ auth()->user()->is_verified ? ' ✓' : '' }})</span>
                    </a>
                    <a href="{{ route('listings.create') }}" class="btn-interactive btn-primary px-4 py-2 bg-leaf text-white font-semibold text-xs uppercase tracking-wider border border-ink">
                        Post something
                    </a>

                    {{-- Notification Bell --}}
                    <div class="relative" x-data="{ open: false }">
                        <button type="button"
                                class="btn-interactive relative p-2 text-ink hover:text-leaf transition-colors"
                                aria-label="Notifications"
                                aria-expanded="false"
                                aria-haspopup="true"
                                @click="open = !open">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                            @if ($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 bg-rust text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 transform -translate-y-1"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform -translate-y-1"
                             @click.outside="open = false"
                             class="absolute right-0 mt-2 w-80 bg-card border-2 border-ink shadow-lg rounded-md z-50"
                             role="menu" aria-label="Notifications">
                            <div class="px-4 py-3 border-b border-ink flex items-center justify-between">
                                <h3 class="font-display font-bold text-sm">Notifications</h3>
                                @if ($unreadCount > 0)
                                    <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs text-leaf hover:text-ink underline">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                            <div class="max-h-96 overflow-y-auto">
                                @if (auth()->user()->unreadNotifications->isEmpty() && auth()->user()->readNotifications->isEmpty())
                                    <p class="px-4 py-6 text-center text-sm text-inksoft">No notifications yet</p>
                                @else
                                    @foreach (auth()->user()->notifications->take(10) as $notification)
                                        @php
                                            $data = $notification->data;
                                            $isUnread = !$notification->read_at;
                                        @endphp
                                        <div class="px-4 py-3 border-b border-line hover:bg-kraft/50 transition-colors
                                            @if ($isUnread) bg-white @else bg-kraft/30 @endif"
                                             role="menuitem">
                                            <div class="flex items-start gap-2">
                                                @if ($data['type'] ?? '' === 'claim_requested')
                                                    <svg class="w-5 h-5 text-leaf shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                @elseif ($data['type'] ?? '' === 'claim_accepted')
                                                    <svg class="w-5 h-5 text-leaf shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                @elseif ($data['type'] ?? '' === 'claim_declined')
                                                    <svg class="w-5 h-5 text-rust shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                                @elseif ($data['type'] ?? '' === 'listing_completed')
                                                    <svg class="w-5 h-5 text-leaf shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                @else
                                                    <svg class="w-5 h-5 text-ink shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 16a3 3 0 100-6 3 3 0 000 6z"/></svg>
                                                @endif
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-ink @if ($isUnread) font-semibold @endif truncate">
                                                        @if ($data['type'] ?? '' === 'claim_requested')
                                                            {{ $data['claimer_name'] ?? 'Someone' }} requested <strong>{{ $data['listing_title'] ?? 'your listing' }}</strong>
                                                        @elseif ($data['type'] ?? '' === 'claim_accepted')
                                                            Your request for <strong>{{ $data['listing_title'] ?? 'an item' }}</strong> was accepted
                                                        @elseif ($data['type'] ?? '' === 'claim_declined')
                                                            Your request for <strong>{{ $data['listing_title'] ?? 'an item' }}</strong> was declined
                                                        @elseif ($data['type'] ?? '' === 'listing_completed')
                                                            <strong>{{ $data['listing_title'] ?? 'Your listing' }}</strong> was picked up
                                                        @else
                                                            {{ $notification->type }}
                                                        @endif
                                                    </p>
                                                    <p class="text-xs text-inksoft truncate">{{ $notification->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                            @if ($isUnread)
                                                <form action="{{ route('notifications.mark-read', $notification) }}" method="POST" class="inline ml-2">
                                                    @csrf
                                                    <button type="submit" class="text-xs text-leaf hover:text-ink" aria-label="Mark as read">✓</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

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
