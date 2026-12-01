<section class="rounded-2xl border border-slate-100 bg-white p-5 shadow-xl shadow-slate-200/60 sm:p-8 lg:p-10" aria-labelledby="organization-title">
    <div class="mb-8">
        <p class="text-sm font-semibold text-[#4CAF50]">Organization membership</p>
        <h1 id="organization-title" class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Register your organization</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Help us understand your organization and its work for biodiversity.</p>
    </div>
    @error('registration')<p class="mb-5 rounded-lg bg-red-50 p-3 text-sm text-red-500" role="alert">{{ $message }}</p>@enderror
    <form wire:submit="submit" class="space-y-5" novalidate>
        @foreach ([['name', 'Organization name', 'text', 'building', 'Organization name'], ['year_established', 'Year established', 'number', 'calendar', 'e.g. 2015'], ['active_member_count', 'Active member count', 'number', 'users', 'e.g. 30'], ['focal_person_name', 'Focal person name', 'text', 'user', 'Full name'], ['focal_person_email', 'Focal person email', 'email', 'email', 'name@example.com'], ['focal_person_phone', 'Focal person phone', 'tel', 'phone', '+254 7xx xxx xxx']] as [$field, $label, $type, $icon, $placeholder])
            <div>
                <label for="org_{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ $label }}</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400" aria-hidden="true">
                        @if ($icon === 'email')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l9 7 9-7M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                        @elseif ($icon === 'phone')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3l2 5-2 2a16 16 0 006 6l2-2 5 2v3a2 2 0 01-2 2A17 17 0 013 5z"/></svg>
                        @elseif ($icon === 'calendar')<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14H3V6a2 2 0 012-2z"/></svg>
                        @else<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0M3 21h18"/></svg>@endif
                    </span>
                    <input id="org_{{ $field }}" type="{{ $type }}" wire:model="form.{{ $field }}" placeholder="{{ $placeholder }}" aria-invalid="{{ $errors->has('form.'.$field) ? 'true' : 'false' }}" class="w-full rounded-lg border px-4 py-3 pl-11 text-sm text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50] {{ $errors->has('form.'.$field) ? 'border-red-500' : 'border-gray-200' }}">
                </div>
                @error('form.'.$field)<p class="mt-1 text-sm text-red-500" role="alert">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <fieldset>
            <legend class="mb-2 text-sm font-semibold text-slate-700">Areas of activity</legend>
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach (['Conservation', 'Research', 'Advocacy', 'Education'] as $area)
                    <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm text-slate-700 transition hover:border-[#4CAF50] hover:bg-green-50"><input type="checkbox" value="{{ $area }}" wire:model="form.areas_of_activity" class="rounded border-slate-300 text-[#4CAF50] focus:ring-[#4CAF50]">{{ $area }}</label>
                @endforeach
            </div>
            @error('form.areas_of_activity')<p class="mt-1 text-sm text-red-500" role="alert">{{ $message }}</p>@enderror
        </fieldset>
        <div>
            <label for="certificate" class="mb-1.5 block text-sm font-semibold text-slate-700">Registration certificate <span class="font-normal text-slate-400">(optional, PDF/JPG/PNG up to 5MB)</span></label>
            <input id="certificate" type="file" wire:model="form.certificate" aria-invalid="{{ $errors->has('form.certificate') ? 'true' : 'false' }}" class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-green-50 file:px-3 file:py-2 file:font-semibold file:text-[#278e61] focus:ring-2 focus:ring-[#4CAF50]">
            @error('form.certificate')<p class="mt-1 text-sm text-red-500" role="alert">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-start gap-3 text-sm leading-6 text-slate-600"><input type="checkbox" wire:model="form.consent_given" class="mt-1 rounded border-slate-300 text-[#4CAF50] focus:ring-[#4CAF50]"><span>I accept the <a class="font-medium text-[#0277BD] underline underline-offset-2" href="{{ route('privacy') }}">privacy notice</a>.</span></label>
        @error('form.consent_given')<p class="text-sm text-red-500" role="alert">{{ $message }}</p>@enderror
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4"><x-turnstile id="organization_captcha" wire:model="form.turnstile" />@error('form.turnstile')<p class="mt-2 text-sm text-red-500" role="alert">{{ $message }}</p>@enderror</div>
        <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="w-full rounded-lg bg-[#4CAF50] py-3 font-semibold text-white shadow-md transition-all hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-[#4CAF50] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">Submit organization application</button>
        <p class="text-center text-xs text-slate-400">Your information is handled according to our privacy notice.</p>
    </form>
</section>
