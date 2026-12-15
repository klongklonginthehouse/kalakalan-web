@extends('layouts.app')

@section('title', 'About Us | Kalakalan')

@section('content')
<section class="page-enter max-w-6xl mx-auto px-6 pt-14 pb-12 grid gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:items-center">
    <div>
        <h1 class="font-display font-extrabold uppercase text-4xl sm:text-5xl lg:text-6xl leading-[0.95] tracking-tight">
            Useful things<br>deserve another chapter.
        </h1>
        <p class="mt-5 text-base sm:text-lg text-inksoft max-w-xl leading-relaxed">
            Kalakalan is a neighbor to neighbor marketplace for materials that still have life in them: the boxes from a delivery, the stack of old textbooks, the shelf that no longer fits.
        </p>
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('listings.index') }}" class="btn-interactive btn-primary px-5 py-3 bg-leaf text-white font-semibold text-xs uppercase tracking-wider border border-ink">Browse materials</a>
            <a href="{{ route('how-it-works') }}" class="btn-interactive px-5 py-3 bg-card text-ink font-semibold text-xs uppercase tracking-wider border border-ink hover:bg-white transition-colors">How it works</a>
        </div>
    </div>

    <div class="border border-ink bg-card p-5 card-interactive">
        <div class="relative aspect-[4/3] overflow-hidden border border-ink flex items-center justify-center p-6 text-center">
            <img src="{{ asset('images/school-project-donation.jpg') }}" alt="A student receiving school supplies during a community distribution" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50"></div>
            <p class="relative z-10 font-display font-bold text-white text-xl sm:text-2xl leading-snug max-w-[16ch] drop-shadow-lg">
                Today's delivery boxes.<br>Tomorrow's school project.
            </p>
        </div>
        <div class="mt-4 flex items-center justify-between text-xs text-inksoft">
            <span class="font-bold uppercase tracking-wider text-ink">One item, many lives</span>
            <span>Posted By Admin</span>
        </div>
    </div>
</section>

<section class="page-enter max-w-6xl mx-auto px-6 pb-14 grid gap-4 lg:grid-cols-[1fr_1.1fr] items-start">
    <h2 class="font-display font-extrabold text-2xl sm:text-3xl leading-tight">Reuse begins close to home.</h2>
    <div class="text-sm text-inksoft leading-relaxed space-y-3">
        <p>
            Most usable material does not leave the barangay, it gets thrown out because no one nearby knows someone else needs it. Kalakalan closes that gap: a shared board where residents, junk shops, schools, and NGOs can post what they have and claim what they need, or buy and sell when money is part of the deal.
        </p>
        <p>
            Some things are given away, some are sold at a fair price. Either way, every pickup keeps a little more weight out of the landfill.
        </p>
        <a href="{{ route('listings.index') }}" class="btn-interactive inline-block text-xs font-bold uppercase tracking-wider text-leaf border-b-2 border-leaf pb-0.5 hover:text-ink hover:border-ink transition-colors">Share locally → reuse → pass it on</a>
    </div>
</section>

<section class="page-enter max-w-6xl mx-auto px-6 pb-14">
    <h2 class="font-display font-bold text-2xl mb-1">Who it is for</h2>
    <p class="text-sm text-inksoft mb-6">Four kinds of neighbors, one shared board.</p>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 form-stagger">
        @foreach ([
            ['Residents', 'Declutter the house and pass on what still works: packaging, furniture, clothes, books.'],
            ['Junk shops', 'Buy scrap by the kilo and sell sorted material to makers and neighbors before it is hauled away.'],
            ['Schools', 'Source art materials, books, and project supplies, and pass on what the school has outgrown.'],
            ['NGOs', 'Coordinate donations and relief supplies with neighbors who actually have them on hand.'],
        ] as [$role, $body])
            <div class="border border-ink bg-card p-5 card-interactive">
                <h3 class="font-display font-bold text-lg">{{ $role }}</h3>
                <p class="text-sm text-inksoft mt-2 leading-relaxed">{{ $body }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="page-enter max-w-6xl mx-auto px-6 pb-14">
    <h2 class="font-display font-bold text-2xl mb-1">What can find a next use?</h2>
    <p class="text-sm text-inksoft mb-6 max-w-2xl">If it is clean, safe, and still usable, it probably belongs here. These are the categories the board is sorted by.</p>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 form-stagger">
        @foreach ([
            ['Paper & Cardboard', 'Boxes, kraft paper, newspaper, clean packaging'],
            ['Plastic', 'Bottles, containers, crates, clean film'],
            ['Metal', 'Cans, sheets, rods, small scrap'],
            ['Glass', 'Bottles, jars, sheets'],
            ['Textiles & Clothing', 'Fabric, clothes, curtains, offcuts'],
            ['Furniture & Wood', 'Shelves, chairs, planks, pallets'],
            ['Electronics', 'Cables, appliances, parts for repair'],
            ['Books & Stationery', 'Textbooks, notebooks, pens, art supplies'],
            ['Other', 'Anything usable that does not fit above'],
        ] as [$category, $examples])
            <div class="border border-ink bg-card px-4 py-3 card-interactive">
                <div class="font-semibold text-sm">{{ $category }}</div>
                <div class="text-xs text-inksoft mt-1 leading-relaxed">{{ $examples }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 border border-dashed border-ink/50 bg-card/60 px-5 py-4 card-interactive">
        <p class="text-sm text-inksoft leading-relaxed">
            <span class="font-semibold text-ink">Not accepted:</span> hazardous waste, broken glass without a container, spoiled food, and anything you would not hand to a neighbor. If it is not safe to carry, it is not a Kalakalan listing.
        </p>
    </div>
</section>

<section class="page-enter max-w-6xl mx-auto px-6 pb-16">
    <div class="border border-ink bg-card px-6 py-8 sm:px-10 grid gap-6 sm:grid-cols-[1.4fr_1fr] sm:items-center card-interactive">
        <div>
            <h2 class="font-display font-extrabold uppercase text-2xl sm:text-3xl leading-tight">Kalakalan is only as good as its neighbors.</h2>
            <p class="text-sm text-inksoft mt-2 max-w-xl leading-relaxed">Kalakalan does not inspect items, verify condition, or arrange pickups. It gives you the board; the trust is built between you and the person across the street.</p>
        </div>
        <div class="flex flex-wrap gap-3 sm:justify-end">
            <a href="{{ route('register') }}" class="btn-interactive btn-primary px-5 py-3 bg-ink text-white font-semibold text-xs uppercase tracking-wider border border-ink">Join the board</a>
            <a href="{{ route('how-it-works') }}" class="btn-interactive px-5 py-3 bg-card text-ink font-semibold text-xs uppercase tracking-wider border border-ink hover:bg-white transition-colors">Read the steps</a>
        </div>
    </div>
</section>
@endsection
