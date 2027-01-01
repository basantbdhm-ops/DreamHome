<div>
    @if ($submitted)
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-7" role="status">
            <div class="grid h-12 w-12 place-items-center rounded-full bg-emerald-600 text-white">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="m5 12 4 4L19 7"/>
                </svg>
            </div>
            <h2 class="mt-5 text-2xl font-black text-[#0b1f3a]">Your site visit is requested</h2>
            <p class="mt-3 leading-7 text-slate-600">Our property advisor will confirm the appointment with you shortly.</p>
            <a href="{{ route('projects') }}" class="mt-6 inline-flex h-12 items-center justify-center rounded-md bg-[#d6b35f] px-6 text-sm font-extrabold text-[#0b1f3a] hover:bg-[#ecc978]">
                Explore projects
            </a>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5" novalidate>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="visit-name" class="text-sm font-bold text-[#0b1f3a]">Full name <span class="font-normal text-slate-400">(optional)</span></label>
                    <input id="visit-name" wire:model="name" type="text" autocomplete="name" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                    @error('name') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="visit-mobile" class="text-sm font-bold text-[#0b1f3a]">Mobile number</label>
                    <div class="mt-2 flex h-12 overflow-hidden rounded-md border border-slate-300 bg-white focus-within:border-[#b18a3d] focus-within:ring-2 focus-within:ring-[#d6b35f]/30">
                        <span class="grid w-16 place-items-center border-r border-slate-200 text-sm font-bold text-slate-600">+91</span>
                        <input id="visit-mobile" wire:model="mobile" type="tel" inputmode="numeric" autocomplete="tel" maxlength="10" placeholder="98765 43210" class="min-w-0 flex-1 px-4 text-sm outline-none">
                    </div>
                    @error('mobile') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="visit-email" class="text-sm font-bold text-[#0b1f3a]">Email address <span class="font-normal text-slate-400">(mobile or email required)</span></label>
                <input id="visit-email" wire:model="email" type="email" autocomplete="email" placeholder="you@example.com" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                @error('email') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="visit-project" class="text-sm font-bold text-[#0b1f3a]">Project</label>
                    <select id="visit-project" wire:model="project" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                        <option value="">Select a project</option>
                        @foreach(config('site.projects') as $project)
                            <option value="{{ $project['name'] }}">{{ $project['name'] }} — {{ $project['location'] }}</option>
                        @endforeach
                    </select>
                    @error('project') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="visit-config" class="text-sm font-bold text-[#0b1f3a]">Configuration <span class="font-normal text-slate-400">(optional)</span></label>
                    <select id="visit-config" wire:model="configuration" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                        <option value="">Any configuration</option>
                        <option value="1 BHK">1 BHK</option>
                        <option value="2 BHK">2 BHK</option>
                        <option value="3 BHK">3 BHK</option>
                        <option value="4 BHK">4 BHK</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="visit-date" class="text-sm font-bold text-[#0b1f3a]">Preferred date</label>
                    <input id="visit-date" wire:model="visitDate" type="date" min="{{ now()->toDateString() }}" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                    @error('visitDate') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="visit-time" class="text-sm font-bold text-[#0b1f3a]">Preferred time</label>
                    <select id="visit-time" wire:model="visitTime" class="mt-2 h-12 w-full rounded-md border border-slate-300 bg-white px-4 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30">
                        <option value="">Select a time</option>
                        <option value="10:00 AM">10:00 AM</option>
                        <option value="12:00 PM">12:00 PM</option>
                        <option value="02:00 PM">02:00 PM</option>
                        <option value="04:00 PM">04:00 PM</option>
                        <option value="06:00 PM">06:00 PM</option>
                    </select>
                    @error('visitTime') <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="visit-message" class="text-sm font-bold text-[#0b1f3a]">Anything else? <span class="font-normal text-slate-400">(optional)</span></label>
                <textarea id="visit-message" wire:model="message" rows="3" placeholder="Tell us about your requirements" class="mt-2 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#b18a3d] focus:ring-2 focus:ring-[#d6b35f]/30"></textarea>
            </div>

            <div class="hidden" aria-hidden="true">
                <label for="visit-website">Website</label>
                <input id="visit-website" wire:model="website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <label class="flex items-start gap-3 text-sm leading-6 text-slate-600">
                <input wire:model="marketingConsent" type="checkbox" class="mt-1 h-4 w-4 rounded border-slate-300 accent-[#b18a3d]">
                <span>I consent to receive site visit and marketing updates. Read our <a href="#" class="font-bold text-[#0b1f3a] underline">privacy policy</a>.</span>
            </label>
            <button type="submit" wire:loading.attr="disabled" class="h-13 w-full rounded-md bg-[#d6b35f] px-6 text-sm font-extrabold text-[#0b1f3a] transition hover:bg-[#ecc978] disabled:cursor-wait disabled:opacity-70">
                <span wire:loading.remove>Request site visit</span>
                <span wire:loading>Submitting...</span>
            </button>
        </form>
    @endif
</div>
