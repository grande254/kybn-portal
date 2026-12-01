<x-layouts-public>
    <x-slot:title>Registration received | KYBN</x-slot:title>
    <section class="rounded-2xl border border-slate-100 bg-white p-8 text-center shadow-xl shadow-slate-200/60 sm:p-12">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-green-50 text-[#4CAF50]">
            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
        </span>
        <p class="mt-6 text-sm font-semibold text-[#4CAF50]">Application received</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Thank you for joining us</h1>
        <p class="mx-auto mt-4 max-w-md text-sm leading-7 text-slate-600">Your registration has been received. We’ll be in touch after our team reviews your application. Together, we can make a difference for nature across Kenya.</p>
        <a class="mt-8 inline-flex w-full items-center justify-center rounded-lg bg-[#4CAF50] px-6 py-3 font-semibold text-white shadow-md transition hover:bg-green-600 sm:w-auto" href="{{ route('home') }}">Back to home</a>
    </section>
</x-layouts-public>
