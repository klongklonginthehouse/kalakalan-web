@extends('layouts.app')

@section('title', 'Post a material | Kalakalan')

@section('content')
<section class="page-enter px-5 py-8 max-w-lg mx-auto">
    <h1 class="font-display text-2xl font-bold mb-1">Post a material</h1>
    <p class="text-sm text-inksoft mb-6">Give it a fair description, the next person deciding whether to pick it up is trusting what you write.</p>

    @if ($errors->any())
        <div class="mb-4 px-4 py-2.5 border-2 border-rust bg-white text-sm notification-enter" role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('listings.store') }}" class="form-stagger space-y-4" enctype="multipart/form-data" id="create-listing-form">
        @csrf

        @php
            $selectedType = old('listing_type', 'donation');
        @endphp

        <fieldset>
            <legend class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">How are you offering this?</legend>
            <div class="grid grid-cols-2 gap-2">
                <label data-type="donation" class="type-option border-2 border-ink bg-white px-3 py-2.5 cursor-pointer transition-colors focus-within:ring-2 focus-within:ring-leaf focus-within:ring-offset-2">
                    <input type="radio" name="listing_type" value="donation" class="sr-only" {{ $selectedType === 'donation' ? 'checked' : '' }}>
                    <span class="block font-semibold text-sm">Donation</span>
                    <span class="block text-xs text-inksoft">Free for anyone to claim</span>
                </label>
                <label data-type="sale" class="type-option border-2 border-ink bg-white px-3 py-2.5 cursor-pointer transition-colors focus-within:ring-2 focus-within:ring-leaf focus-within:ring-offset-2">
                    <input type="radio" name="listing_type" value="sale" class="sr-only" {{ $selectedType === 'sale' ? 'checked' : '' }}>
                    <span class="block font-semibold text-sm">For sale</span>
                    <span class="block text-xs text-inksoft">Set a price, cash on pickup</span>
                </label>
            </div>
            @error('listing_type')<p class="text-xs text-rust mt-1">{{ $message }}</p>@enderror
        </fieldset>

        <div id="price-field" class="{{ $selectedType === 'sale' ? '' : 'hidden' }}">
            <label for="listing-price" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Price (total, in pesos)</label>
            <input type="number" step="0.01" min="0.01" name="price" id="listing-price" value="{{ old('price') }}" placeholder="e.g. 120"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">
            <p class="text-xs text-inksoft mt-1">For the whole listing. Payment is cash on pickup, never in advance.</p>
            @error('price')<p class="text-xs text-rust mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="listing-category" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Category</label>
            <select name="category" id="listing-category" class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">
                @foreach ($categories as $key => $cat)
                    <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $cat['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="listing-title" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">What is it?</label>
            <input type="text" name="title" id="listing-title" value="{{ old('title') }}" placeholder="e.g. Old wooden dining table"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
            @error('title')<p class="text-xs text-rust mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3">
            <div class="flex-1">
                <label for="listing-quantity" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Amount</label>
                <input type="number" step="0.01" min="0.01" name="quantity_value" id="listing-quantity" value="{{ old('quantity_value') }}" placeholder="e.g. 15"
                       class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
            </div>
            <div class="flex-1">
                <label for="listing-unit" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Unit</label>
                <select name="quantity_unit" id="listing-unit" class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">
                    @foreach ($units as $key => $label)
                        <option value="{{ $key }}" {{ old('quantity_unit') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="listing-condition" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Condition</label>
            <select name="condition" id="listing-condition" class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">
                @foreach ($conditions as $condition)
                    <option value="{{ $condition }}" {{ old('condition') === $condition ? 'selected' : '' }}>{{ $condition }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="listing-description" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Details (optional)</label>
            <textarea name="description" id="listing-description" rows="3" placeholder="Any scratches, missing parts, why you're letting it go…"
                      class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="listing-location" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Pickup location / barangay</label>
            <input type="text" name="location" id="listing-location" value="{{ old('location') }}" placeholder="e.g. Purok 4, near the covered court"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
            @error('location')<p class="text-xs text-rust mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="listing-contact" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Contact (shown only once you accept a request)</label>
            <input type="text" name="contact" id="listing-contact" value="{{ old('contact') }}" placeholder="Phone, Messenger name, etc."
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
            @error('contact')<p class="text-xs text-rust mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="listing-photo" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Photo (optional)</label>
            <input type="file" name="photo" id="listing-photo" accept="image/png,image/jpeg,image/webp"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">
            <p class="text-xs text-inksoft mt-1">JPG, PNG, or WEBP, up to 4MB. One clear photo helps people decide faster.</p>
            @error('photo')<p class="text-xs text-rust mt-1">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-leaf text-white">Post listing</button>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('create-listing-form');
    if (form) {
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.classList.contains('btn-loading')) {
                btn.classList.add('btn-loading');
                btn.disabled = true;
            }
        });
    }

    const options = document.querySelectorAll('.type-option');
    const priceField = document.getElementById('price-field');
    const priceInput = document.getElementById('listing-price');

    function syncType() {
        const checked = document.querySelector('input[name="listing_type"]:checked');
        const isSale = checked?.value === 'sale';

        options.forEach((option) => {
            const active = option.dataset.type === checked?.value;
            option.classList.toggle('bg-leaf', active);
            option.classList.toggle('text-white', active);
            option.classList.toggle('bg-white', !active);
            option.querySelectorAll('span').forEach((span) => {
                span.classList.toggle('text-inksoft', !active);
            });
        });

        if (priceField && priceInput) {
            priceField.classList.toggle('hidden', !isSale);
            priceInput.required = isSale;
        }
    }

    options.forEach((option) => {
        option.querySelector('input')?.addEventListener('change', syncType);
    });
    syncType();
});
</script>
@endsection
