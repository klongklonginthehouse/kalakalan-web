@extends('layouts.app')

@section('title', 'How it Works | Kalakalan')

@section('content')
<section class="page-enter max-w-6xl mx-auto px-6 pt-14 pb-10">
    <div class="max-w-3xl">
        <h1 class="font-display font-extrabold uppercase text-4xl sm:text-5xl lg:text-6xl leading-[0.95] tracking-tight">
            From leftover<br>to local resource.
        </h1>
        <p class="mt-5 text-base sm:text-lg text-inksoft max-w-2xl leading-relaxed">
            Kalakalan connects neighbors who have usable materials with neighbors who need them. Give it away or sell it, claim it or buy it, then meet for the handoff.
        </p>
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('listings.create') }}" class="btn-interactive btn-primary px-5 py-3 bg-leaf text-white font-semibold text-xs uppercase tracking-wider border border-ink">Post something</a>
            <a href="{{ route('listings.index') }}" class="btn-interactive px-5 py-3 bg-card text-ink font-semibold text-xs uppercase tracking-wider border border-ink hover:bg-white transition-colors">Browse materials</a>
        </div>
    </div>
</section>

<section class="page-enter max-w-6xl mx-auto px-6 pb-14">
    <h2 class="font-display font-bold text-2xl mb-1">A simple handoff, step by step</h2>
    <p class="text-sm text-inksoft mb-6">Five steps from "may paggamitan pa ba ito?" to "may bagong gamit na."</p>

    <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 form-stagger">
        @foreach ([
            ['01', 'Post a material', 'Snap a photo, add a short description, and set the condition and quantity. Choose Donation to give it away, or For sale to set a price.'],
            ['02', 'Find a useful item', 'Browse by category or search the marketplace. Each listing shows its condition, location, price or donation tag, and current status.'],
            ['03', 'Request or buy', 'Pick a pickup time and send a request. The owner accepts or declines; your contact details are only shared once they accept.'],
            ['04', 'Agree on a safe pickup', 'Once the request is accepted, both sides can reach each other and agree on a public meeting spot during daytime. For a sale, pay in cash when you meet, never in advance. Check the item before you take it home.'],
            ['05', 'Mark picked up', 'Once the handoff happens, the owner marks it picked up, that is what keeps the listings honest and the totals accurate.'],
        ] as [$number, $heading, $body])
            <li class="border border-ink bg-card p-5 flex flex-col card-interactive">
                <span class="font-display font-extrabold text-3xl text-leaf/40 leading-none">{{ $number }}</span>
                <h3 class="font-display font-bold text-lg mt-3">{{ $heading }}</h3>
                <p class="text-sm text-inksoft mt-2 leading-relaxed">{!! $body !!}</p>
            </li>
        @endforeach
    </ol>
</section>

<section class="page-enter max-w-6xl mx-auto px-6 pb-14 grid gap-4 lg:grid-cols-2 items-start">
    <div class="border border-ink bg-card card-interactive">
        <div class="px-5 py-3 border-b border-ink">
            <h2 class="font-display font-bold text-lg">What the statuses mean</h2>
        </div>
        <div class="divide-y divide-line">
            @foreach ([
                ['AVAILABLE', 'leaf', 'Still up for grabs. Anyone signed in can send a pickup request.'],
                ['REQUESTED', 'marigold', 'Someone asked for it and is waiting for the poster to accept or decline. Contact details stay hidden.'],
                ['CLAIMED', 'marigold', 'The poster accepted the request. Coordinate the handoff; the contact is now visible.'],
                ['PICKED UP', 'ink', 'The owner confirmed the handoff. It is no longer available.'],
            ] as [$label, $color, $text])
                <div class="flex items-start gap-3 px-5 py-4">
                    <span class="shrink-0 mt-0.5 border border-ink bg-{{ $color }} text-{{ $color === 'marigold' ? 'ink' : 'white' }} font-bold text-[10px] uppercase tracking-wider px-2 py-1">{{ $label }}</span>
                    <p class="text-sm text-inksoft leading-relaxed">{{ $text }}</p>
                </div>
            @endforeach
        </div>
        <p class="px-5 py-3 border-t border-line text-xs text-inksoft">A listing can only be marked picked up by the person who posted it.</p>
    </div>

    <div class="border border-ink bg-card card-interactive">
        <div class="px-5 py-3 border-b border-ink">
            <h2 class="font-display font-bold text-lg">Coordinate with care</h2>
        </div>
        <ul class="divide-y divide-line text-sm text-inksoft">
            @foreach ([
                'Meet in a public, well lit place: a barangay hall, a school gate, a covered court.',
                'Check the item before you take it. Kalakalan does not inspect or guarantee condition.',
                'For a sale, pay in cash on pickup. Never send money before the item is in your hands.',
                'Bring help for anything heavy or sharp, and never enter a stranger\'s home alone.',
                'If something feels off, cancel the claim. No item is worth the risk.',
            ] as $tip)
                <li class="px-5 py-3.5 flex gap-3 leading-relaxed">
                    <span class="text-leaf font-bold shrink-0">✓</span>
                    <span>{{ $tip }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="page-enter max-w-6xl mx-auto px-6 pb-16">
    <div class="border border-ink bg-marigold/20 px-6 py-8 sm:px-10 sm:py-10 flex flex-col sm:flex-row sm:items-center gap-6 justify-between card-interactive">
        <div>
            <h2 class="font-display font-extrabold uppercase text-2xl sm:text-3xl leading-tight">Give something a next use.</h2>
            <p class="text-sm text-inksoft mt-2 max-w-xl">Start with one box, one sack, one shelf you no longer need. Someone nearby probably does.</p>
        </div>
        <a href="{{ route('listings.create') }}" class="btn-interactive btn-primary shrink-0 px-5 py-3 bg-ink text-white font-semibold text-xs uppercase tracking-wider border border-ink">Post something</a>
    </div>
</section>
@endsection