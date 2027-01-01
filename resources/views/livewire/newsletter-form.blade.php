<div>
    @if ($subscribed)
        <div class="rounded-md border border-emerald-300/40 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-900" role="status">
            Thank you. You’re subscribed to Dreame Homes updates.
        </div>
    @else
        <form wire:submit="subscribe" class="space-y-4" novalidate>
            <div class="flex flex-col gap-3 sm:flex-row">
                <label for="newsletter-email" class="sr-only">Email address</label>
                <input
                    id="newsletter-email"
                    wire:model="email"
                    type="email"
                    autocomplete="email"
                    placeholder="Enter your email address"
                    class="h-12 min-w-0 flex-1 rounded-md border border-white/20 bg-white/10 px-4 text-sm text-white placeholder:text-white/55 outline-none focus:border-[#d6b35f] focus:ring-2 focus:ring-[#d6b35f]/30"
                >
                <button type="submit"
                        class="h-12 rounded-md bg-[#d6b35f] px-6 text-sm font-extrabold text-[#0b1f3a] transition hover:bg-[#ecc978] disabled:cursor-wait disabled:opacity-70"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove>Subscribe</span>
                    <span wire:loading>Subscribing...</span>
                </button>
            </div>

            <div class="hidden" aria-hidden="true">
                <label for="newsletter-website">Website</label>
                <input id="newsletter-website" wire:model="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <label class="flex items-start gap-3 text-xs leading-5 text-white/70">
                <input wire:model="marketingConsent" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-white/30 bg-white/10 accent-[#d6b35f]">
                <span>I consent to receive marketing updates. Read our <a href="#" class="font-bold text-[#e0c276] underline">privacy policy</a>.</span>
            </label>

            @error('email')
                <p class="text-sm font-semibold text-red-200" role="alert">{{ $message }}</p>
            @enderror
            @error('marketingConsent')
                <p class="text-sm font-semibold text-red-200" role="alert">{{ $message }}</p>
            @enderror
        </form>
    @endif
</div>
