<div class="grid gap-8 lg:grid-cols-2">
    {{-- Profile Information --}}
    <div class="border-2 border-ink bg-card p-6 card-interactive">
        <h2 class="font-display font-bold text-lg mb-4">Profile Information</h2>

        @if (session('status'))
            <div class="mb-4 px-4 py-2.5 border-2 border-leaf bg-white text-sm notification-enter" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4" id="profile-form">
            @csrf
            <div>
                <label for="name" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Name</label>
                <input type="text" name="name" id="name" value="{{ auth()->user()->name }}"
                       class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required autofocus>
            </div>

            <div>
                <label for="location" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Barangay / Location</label>
                <input type="text" name="location" id="location" value="{{ auth()->user()->location }}"
                       class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required placeholder="e.g. Purok 4, near the covered court">
            </div>

            <div>
                <label for="email" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Email</label>
                <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" readonly
                       class="input-animated w-full border-2 border-ink bg-kraft/50 px-3 py-2 text-base sm:text-sm">
                <p class="text-xs text-inksoft mt-1">Email cannot be changed. Contact support if needed.</p>
            </div>

            <div>
                <label for="role" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Role</label>
                <select name="role" id="role" disabled
                        class="input-animated w-full border-2 border-ink bg-kraft/50 px-3 py-2 text-base sm:text-sm">
                    <option value="{{ auth()->user()->role }}">{{ auth()->user()->roleLabel() }}</option>
                </select>
                <p class="text-xs text-inksoft mt-1">Role is assigned at registration and cannot be changed.</p>
            </div>

            @if (auth()->user()->is_verified)
                <div class="flex items-center gap-2 text-sm text-leaf">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>Your account is verified.</span>
                </div>
            @else
                <div class="flex items-center gap-2 text-sm text-inksoft">
                    <svg class="w-5 h-5 shrink-0 text-rust" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 100 2v3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 00-1.414 0L9 5.414V3z" clip-rule="evenodd"/></svg>
                    <span>Your account is not verified. Admins can verify you.</span>
                </div>
            @endif

            <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-leaf text-white mt-2">Save changes</button>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="border-2 border-ink bg-card p-6 card-interactive">
        <h2 class="font-display font-bold text-lg mb-4">Change Password</h2>

        @if (session('status'))
            <div class="mb-4 px-4 py-2.5 border-2 border-leaf bg-white text-sm notification-enter" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4" id="password-form">
            @csrf
            <div>
                <label for="current_password" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Current Password</label>
                <div class="relative">
                    <input type="password" name="current_password" id="current_password"
                           class="input-animated w-full border-2 border-ink bg-white px-3 py-2 pr-11 text-base sm:text-sm" required autocomplete="current-password">
                    <button type="button" id="profile-current-toggle"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-inksoft hover:text-ink"
                            aria-label="Show password" aria-pressed="false">
                        <svg id="profile-current-eye-hidden" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.875 10.875a3 3 0 11-4.243-4.243m7.5 7.5a3 3 0 00-4.243-4.243m-6 6a9 9 0 010-12m3 3a3 3 0 000 6z"/>
                        </svg>
                        <svg id="profile-current-eye-visible" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
                @error('current_password')
                    <p class="text-xs text-rust mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">New Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password"
                           class="input-animated w-full border-2 border-ink bg-white px-3 py-2 pr-11 text-base sm:text-sm" required autocomplete="new-password"
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button type="button" id="profile-new-toggle"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-inksoft hover:text-ink"
                            aria-label="Show password" aria-pressed="false">
                        <svg id="profile-new-eye-hidden" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.875 10.875a3 3 0 11-4.243-4.243m7.5 7.5a3 3 0 00-4.243-4.243m-6 6a9 9 0 010-12m3 3a3 3 0 000 6z"/>
                        </svg>
                        <svg id="profile-new-eye-visible" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="text-xs text-rust mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="input-animated w-full border-2 border-ink bg-white px-3 py-2 pr-11 text-base sm:text-sm" required autocomplete="new-password">
                    <button type="button" id="profile-confirm-toggle"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-inksoft hover:text-ink"
                            aria-label="Show password" aria-pressed="false">
                        <svg id="profile-confirm-eye-hidden" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.875 10.875a3 3 0 11-4.243-4.243m7.5 7.5a3 3 0 00-4.243-4.243m-6 6a9 9 0 010-12m3 3a3 3 0 000 6z"/>
                        </svg>
                        <svg id="profile-confirm-eye-visible" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-ink text-white">Update password</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    window.wirePasswordToggle('profile-current-toggle', 'current_password', 'profile-current-eye-hidden', 'profile-current-eye-visible');
    window.wirePasswordToggle('profile-new-toggle', 'password', 'profile-new-eye-hidden', 'profile-new-eye-visible');
    window.wirePasswordToggle('profile-confirm-toggle', 'password_confirmation', 'profile-confirm-eye-hidden', 'profile-confirm-eye-visible');

    ['profile-form', 'password-form'].forEach(id => {
        const form = document.getElementById(id);
        if (form) {
            form.addEventListener('submit', (e) => {
                const btn = form.querySelector('button[type="submit"]');
                if (btn && !btn.classList.contains('btn-loading')) {
                    btn.classList.add('btn-loading');
                    btn.disabled = true;
                }
            });
        }
    });
});
</script>