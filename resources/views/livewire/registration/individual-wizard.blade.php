<section class="rounded-2xl border border-slate-100 bg-white p-5 shadow-xl shadow-slate-200/60 sm:p-8 lg:p-10">
    <p class="text-sm font-semibold text-[#4CAF50]">Membership application</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Individual registration</h1>
    <p class="mb-7 mt-2 text-sm text-slate-500">Step {{ $step }} of 3 · Tell us about yourself and how you would like to contribute.</p>

    <ol class="mb-9 flex items-start" aria-label="Registration progress">
        @foreach (['Identity', 'Interests', 'Consent'] as $i => $title)
            @php($stepNumber = $i + 1)
            <li class="relative flex flex-1 flex-col items-center text-center" @if ($step === $stepNumber) aria-current="step" @endif>
                @if ($i > 0)<span class="absolute right-1/2 top-5 h-0.5 w-full {{ $step > $i ? 'bg-[#4CAF50]' : 'bg-slate-200' }}" aria-hidden="true"></span>@endif
                <span class="relative z-10 grid h-10 w-10 place-items-center rounded-full text-sm font-bold {{ $step === $stepNumber ? 'bg-[#4CAF50] text-white shadow-lg shadow-green-200' : ($step > $stepNumber ? 'bg-green-100 text-[#278e61]' : 'bg-slate-100 text-slate-400') }}">
                    @if ($step > $stepNumber)<svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.415l-7.2 7.2a1 1 0 01-1.415 0l-3.2-3.2a1 1 0 011.415-1.415l2.493 2.493 6.493-6.493a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>@else {{ $stepNumber }}@endif
                </span>
                <span class="mt-2 text-xs font-medium {{ $step >= $stepNumber ? 'text-slate-700' : 'text-slate-400' }}">{{ $title }}</span>
            </li>
        @endforeach
    </ol>

    @error('registration') <p class="mb-4 text-red-700" role="alert">{{ $message }}</p> @enderror
    <form wire:submit="submit" class="space-y-5" novalidate>
        @error('registration') <p class="rounded-lg bg-red-50 p-3 text-sm text-red-500" role="alert">{{ $message }}</p> @enderror
        @if ($step === 1)
            <div>
                <label for="full_name" class="block text-sm font-medium">Full name</label>
                <div class="relative mt-1.5"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400" aria-hidden="true"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0M3 21h18"/></svg></span><input id="full_name" type="text" wire:model="form.full_name" autocomplete="name" aria-invalid="{{ $errors->has('form.full_name') ? 'true' : 'false' }}" class="w-full rounded-lg border px-4 py-3 pl-11 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#4CAF50] focus:ring-2 focus:ring-[#4CAF50] {{ $errors->has('form.full_name') ? 'border-red-500' : 'border-gray-200' }}"></div>
                @error('form.full_name') <p class="mt-1 text-sm text-red-500" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <div class="relative mt-1.5"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400" aria-hidden="true"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l9 7 9-7M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg></span><input id="email" type="email" wire:model="form.email" autocomplete="email" aria-invalid="{{ $errors->has('form.email') ? 'true' : 'false' }}" class="w-full rounded-lg border px-4 py-3 pl-11 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#4CAF50] focus:ring-2 focus:ring-[#4CAF50] {{ $errors->has('form.email') ? 'border-red-500' : 'border-gray-200' }}"></div>
                @error('form.email') <p class="mt-1 text-sm text-red-500" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium">Phone (+254...)</label>
                <div class="relative mt-1.5"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400" aria-hidden="true"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3l2 5-2 2a16 16 0 006 6l2-2 5 2v3a2 2 0 01-2 2A17 17 0 013 5z"/></svg></span><input id="phone" type="tel" wire:model="form.phone" autocomplete="tel" aria-invalid="{{ $errors->has('form.phone') ? 'true' : 'false' }}" class="w-full rounded-lg border px-4 py-3 pl-11 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#4CAF50] focus:ring-2 focus:ring-[#4CAF50] {{ $errors->has('form.phone') ? 'border-red-500' : 'border-gray-200' }}"></div>
                @error('form.phone') <p class="mt-1 text-sm text-red-500" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="date_of_birth" class="block text-sm font-medium">Date of birth</label>
                <input id="date_of_birth" type="date" wire:model="form.date_of_birth" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                @error('form.date_of_birth') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="county_id" class="block text-sm font-medium">County</label>
                <select id="county_id" wire:model="form.county_id" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                    <option value="">Select a county</option>
                    @foreach ($counties as $county)
                        <option value="{{ $county->id }}">{{ $county->name }}</option>
                    @endforeach
                </select>
                @error('form.county_id') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="gender" class="block text-sm font-medium">Gender</label>
                <select id="gender" wire:model="form.gender" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                    <option value="">Select</option>
                    @foreach (\App\Enums\Gender::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                    @endforeach
                </select>
                @error('form.gender') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
            </div>
            <button type="button" wire:click="next"
                    class="w-full rounded-lg bg-[#4CAF50] py-3 font-semibold text-white shadow-md transition-all hover:bg-green-600 sm:w-auto sm:px-8">Continue</button>
        @elseif ($step === 2)
            <div>
                <label for="affiliation_type" class="block text-sm font-medium">Affiliation type</label>
                <select id="affiliation_type" wire:model="form.affiliation_type" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                    <option value="">Select</option>
                    @foreach (\App\Enums\AffiliationType::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                    @endforeach
                </select>
                @error('form.affiliation_type') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="affiliation_name" class="block text-sm font-medium">Organization / institution name</label>
                <input id="affiliation_name" type="text" wire:model="form.affiliation_name" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                @error('form.affiliation_name') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
            </div>
            <fieldset>
                <legend class="text-sm font-medium">Interests</legend>
                @foreach ($interests as $interest)
                    <label class="mt-1 flex items-center gap-2 text-sm">
                        <input type="checkbox" value="{{ $interest->id }}" wire:model="form.interests">
                        {{ $interest->name }}
                    </label>
                @endforeach
            </fieldset>
            <div>
                <label for="experience" class="block text-sm font-medium">Biodiversity experience</label>
                <select id="experience" wire:model="form.biodiversity_experience" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                    <option value="">Select</option>
                    @foreach (\App\Enums\BiodiversityExperience::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="volunteer_areas" class="block text-sm font-medium">Volunteer areas</label>
                <select id="volunteer_areas" multiple wire:model="form.volunteer_areas" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                    @foreach (['Conservation', 'Research', 'Advocacy', 'Education'] as $area)
                        <option value="{{ $area }}">{{ $area }}</option>
                    @endforeach
                </select>
                @error('form.volunteer_areas') <p role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                <button type="button" wire:click="previous" class="rounded-lg px-4 py-3 text-sm font-semibold text-gray-500 transition hover:text-gray-800">Back</button>
                <button type="button" wire:click="next" class="w-full rounded-lg bg-[#4CAF50] py-3 font-semibold text-white shadow-md transition-all hover:bg-green-600 sm:w-auto sm:px-8">Continue</button>
            </div>
        @else
            @if ($form->calculateCategory()?->value === 'junior')
                <fieldset class="space-y-3 rounded border border-[#FBC02D] p-4">
                    <legend class="px-1 text-sm font-medium text-[#FBC02D]">Guardian consent (required for juniors)</legend>
                    <div>
                        <label for="guardian_name" class="block text-sm font-medium">Guardian name</label>
                        <input id="guardian_name" type="text" wire:model="form.guardian_name" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                        @error('form.guardian_name') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="guardian_phone" class="block text-sm font-medium">Guardian phone</label>
                        <input id="guardian_phone" type="tel" wire:model="form.guardian_phone" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:ring-2 focus:ring-[#4CAF50] focus:border-[#4CAF50]">
                        @error('form.guardian_phone') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" wire:model="form.guardian_consent"> Guardian consent given
                    </label>
                    @error('form.guardian_consent') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
                </fieldset>
            @endif
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model="form.consent_given">
                I accept the <a class="text-[#0277BD] underline" href="{{ route('privacy') }}">privacy notice</a>.
            </label>
            @error('form.consent_given') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model="form.whatsapp_opt_in"> Send updates on WhatsApp
            </label>
            <div>
                <x-turnstile id="individual_captcha" wire:model="form.turnstile" />
                @error('form.turnstile') <p class="text-sm text-[#D32F2F]" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                <button type="button" wire:click="previous" class="rounded-lg px-4 py-3 text-sm font-semibold text-gray-500 transition hover:text-gray-800">Back</button>
                <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="w-full rounded-lg bg-[#4CAF50] py-3 font-semibold text-white shadow-md transition-all hover:bg-green-600 sm:w-auto sm:px-10">Submit application</button>
            </div>
        @endif
    </form>
</section>
