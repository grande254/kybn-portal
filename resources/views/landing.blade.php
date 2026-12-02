<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4CAF50">
    <meta name="description" content="Join the Kenyan Youth Biodiversity Network to connect, learn, and lead the conservation of Kenya's natural heritage.">
    <title>Kenyan Youth Biodiversity Network | Join the Movement</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 shadow-sm backdrop-blur">
        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-3 px-4 py-3 sm:flex-nowrap sm:px-6 lg:px-8" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-2.5" aria-label="KYBN home">
                <img src="{{ asset('images/kybn-logo.png') }}" alt="KYBN Logo" class="h-12 w-auto object-contain">
            </a>
            <div class="order-3 flex w-full items-center justify-center gap-5 sm:order-2 sm:w-auto sm:gap-6 lg:gap-8">
                <a href="#why-join" class="whitespace-nowrap text-xs font-medium text-slate-600 transition-all duration-300 hover:text-[#4CAF50] sm:text-sm">Why Join Us</a>
                <a href="#faq" class="whitespace-nowrap text-xs font-medium text-slate-600 transition-all duration-300 hover:text-[#4CAF50] sm:text-sm">FAQ</a>
                <a href="{{ route('privacy') }}" class="whitespace-nowrap text-xs font-medium text-slate-600 transition-all duration-300 hover:text-[#4CAF50] sm:text-sm">Privacy Policy</a>
            </div>
            <a href="/admin" class="order-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition-all duration-300 hover:border-[#4CAF50] hover:text-[#4CAF50] sm:order-3 sm:px-4 sm:text-sm">Admin Login</a>
        </nav>
    </header>

    <main>
        <section class="relative isolate overflow-hidden bg-gradient-to-br from-[#4CAF50] via-[#269b72] to-[#0277BD] text-white">
            <div class="pointer-events-none absolute inset-0 -z-10 opacity-20" aria-hidden="true">
                <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs><pattern id="hero-pattern" width="52" height="52" patternUnits="userSpaceOnUse"><path d="M0 26h52M26 0v52" fill="none" stroke="white" stroke-width=".7"/><circle cx="26" cy="26" r="2" fill="white"/></pattern></defs>
                    <rect width="100%" height="100%" fill="url(#hero-pattern)"/>
                </svg>
            </div>
            <div class="pointer-events-none absolute -right-24 -top-32 -z-10 h-96 w-96 rounded-full border border-white/15" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-56 -left-24 -z-10 h-[32rem] w-[32rem] rounded-full border border-white/15" aria-hidden="true"></div>
            <div class="mx-auto flex min-h-[34rem] max-w-7xl flex-col items-center justify-center px-4 py-20 text-center sm:px-6 sm:py-24 lg:min-h-[40rem] lg:px-8">
                <span class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-white/90 backdrop-blur-sm sm:text-sm">
                    <span class="h-2 w-2 rounded-full bg-[#FBC02D]"></span> Kenyan Youth Biodiversity Network
                </span>
                <h1 class="max-w-4xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">Empowering Kenyan Youth for a <span class="text-[#FBC02D]">Greener Tomorrow</span></h1>
                <p class="mt-6 max-w-2xl text-base leading-7 text-white/90 sm:text-lg sm:leading-8">Join the Kenyan Youth Biodiversity Network. Connect, learn, and lead the charge in conserving our natural heritage.</p>
                <div class="mt-10 flex w-full max-w-2xl flex-col gap-4 sm:flex-row sm:justify-center">
                    <a href="{{ route('registration.individual') }}" class="inline-flex min-h-14 w-full items-center justify-center gap-2 rounded-xl bg-white px-7 py-4 text-base font-bold text-[#278e61] shadow-xl shadow-slate-900/15 transition-all duration-300 hover:-translate-y-0.5 hover:bg-green-50 hover:shadow-2xl focus:outline-none focus:ring-4 focus:ring-white/40 sm:w-auto">
                        Register as Individual
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('registration.organization') }}" class="inline-flex min-h-14 w-full items-center justify-center rounded-xl border-2 border-white/80 bg-white/5 px-7 py-4 text-base font-bold text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/15 focus:outline-none focus:ring-4 focus:ring-white/40 sm:w-auto">Register as Organization</a>
                </div>
                <a href="#why-join" class="mt-12 inline-flex items-center gap-2 text-sm font-medium text-white/80 transition-all duration-300 hover:text-white">Discover the network <span aria-hidden="true">↓</span></a>
            </div>
        </section>

        <section class="border-b border-slate-100 bg-white" aria-label="KYBN at a glance">
            <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-slate-100 px-4 py-5 sm:grid-cols-3 sm:divide-x sm:divide-y-0 sm:px-6 lg:px-8">
                <div class="flex items-center justify-center gap-3 py-4 sm:py-2"><span class="text-2xl font-extrabold text-[#4CAF50]">47</span><span class="text-sm font-medium text-slate-600">Counties Represented</span></div>
                <div class="flex items-center justify-center gap-3 py-4 sm:py-2"><span class="text-2xl font-extrabold text-[#0277BD]">1,000+</span><span class="text-sm font-medium text-slate-600">Active Members</span></div>
                <div class="flex items-center justify-center gap-3 py-4 sm:py-2"><span class="text-2xl font-extrabold text-[#4CAF50]">100%</span><span class="text-sm font-medium text-slate-600">Free to Join</span></div>
            </div>
        </section>

        <section id="why-join" class="scroll-mt-24 bg-slate-50 px-4 py-20 sm:px-6 sm:py-24 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#4CAF50]">Why join KYBN</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Turn your care for nature into action</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Find your people, grow your skills, and help shape a future where people and biodiversity thrive together.</p>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <article class="rounded-2xl border border-slate-100 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-[#4CAF50]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </span>
                        <h3 class="mt-6 text-xl font-bold text-slate-900">Connect &amp; Network</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Meet like-minded young people from across Kenya, exchange ideas, and build lasting connections around a shared commitment to biodiversity.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-100 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-[#4CAF50]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2zM8 7h8m-8 4h8"/></svg>
                        </span>
                        <h3 class="mt-6 text-xl font-bold text-slate-900">Capacity Building</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Take part in workshops, training, and learning opportunities that build the knowledge and confidence to make a difference.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-100 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-green-50 text-[#4CAF50]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                        </span>
                        <h3 class="mt-6 text-xl font-bold text-slate-900">Advocacy &amp; Impact</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Help bring youth voices into conservation conversations and advocate for policies that protect nature and support communities.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-white px-4 py-20 sm:px-6 sm:py-24 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0277BD]">A place for every generation</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Who can join?</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Whether you are just getting started or bring years of experience, there is a role for you in the network.</p>
                </div>
                <div class="mx-auto mt-12 grid max-w-5xl gap-5 md:grid-cols-3">
                    <article class="rounded-2xl border border-amber-100 bg-amber-50/60 p-6 text-center"><span class="inline-flex rounded-full bg-[#FBC02D]/20 px-3 py-1 text-xs font-bold uppercase tracking-wide text-amber-800">Ages 12–17</span><h3 class="mt-4 text-xl font-bold text-slate-900">Junior Members</h3><p class="mt-3 text-sm leading-6 text-slate-600">Young nature champions learning and taking action. Guardian consent is required.</p></article>
                    <article class="rounded-2xl border border-green-100 bg-green-50/60 p-6 text-center"><span class="inline-flex rounded-full bg-[#4CAF50]/15 px-3 py-1 text-xs font-bold uppercase tracking-wide text-[#278e61]">Ages 18–35</span><h3 class="mt-4 text-xl font-bold text-slate-900">Youth Members</h3><p class="mt-3 text-sm leading-6 text-slate-600">Active members with full voting rights and opportunities to lead network initiatives.</p></article>
                    <article class="rounded-2xl border border-sky-100 bg-sky-50/60 p-6 text-center"><span class="inline-flex rounded-full bg-[#0277BD]/10 px-3 py-1 text-xs font-bold uppercase tracking-wide text-[#0277BD]">Ages 35+</span><h3 class="mt-4 text-xl font-bold text-slate-900">Kaya Council</h3><p class="mt-3 text-sm leading-6 text-slate-600">Experienced members sharing guidance through advisory and mentorship roles.</p></article>
                </div>
                <div class="mt-10 text-center"><a href="{{ route('registration.individual') }}" class="inline-flex items-center gap-2 font-bold text-[#278e61] transition-all duration-300 hover:gap-3">Find your place in KYBN <span aria-hidden="true">→</span></a></div>
            </div>
        </section>

        <section id="faq" class="scroll-mt-24 bg-slate-50 px-4 py-20 sm:px-6 sm:py-24 lg:px-8">
            <div class="mx-auto max-w-4xl">
                <div class="text-center"><p class="text-sm font-bold uppercase tracking-[0.18em] text-[#4CAF50]">Good to know</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Frequently asked questions</h2></div>
                <div class="mt-10 grid gap-4">
                    <details class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm open:border-green-200 open:shadow-md sm:p-6"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900">Is it free to join?<span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-green-50 text-[#4CAF50] transition-all duration-300 group-open:rotate-45" aria-hidden="true"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg></span></summary><p class="mt-4 pr-10 text-sm leading-7 text-slate-600">Yes, absolutely. KYBN membership is completely free.</p></details>
                    <details class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm open:border-green-200 open:shadow-md sm:p-6"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900">Do I need to be a scientist to join?<span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-green-50 text-[#4CAF50] transition-all duration-300 group-open:rotate-45" aria-hidden="true"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg></span></summary><p class="mt-4 pr-10 text-sm leading-7 text-slate-600">No. We welcome people from all backgrounds, skills, and areas of interest.</p></details>
                    <details class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm open:border-green-200 open:shadow-md sm:p-6"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900">What happens after I register?<span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-green-50 text-[#4CAF50] transition-all duration-300 group-open:rotate-45" aria-hidden="true"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg></span></summary><p class="mt-4 pr-10 text-sm leading-7 text-slate-600">Our coordinators review your application and get in touch with you about the next steps.</p></details>
                    <details class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm open:border-green-200 open:shadow-md sm:p-6"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-slate-900">How is my data protected?<span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-green-50 text-[#4CAF50] transition-all duration-300 group-open:rotate-45" aria-hidden="true"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg></span></summary><p class="mt-4 pr-10 text-sm leading-7 text-slate-600">We handle your personal information with care and in line with the Kenya Data Protection Act. See our <a href="{{ route('privacy') }}" class="font-semibold text-[#0277BD] underline underline-offset-2 hover:text-[#4CAF50]">privacy notice</a> for details.</p></details>
                </div>
            </div>
        </section>

        <section class="px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="mx-auto flex max-w-6xl flex-col gap-8 rounded-3xl bg-gradient-to-br from-green-50 to-sky-50 p-7 ring-1 ring-green-100 sm:p-10 md:flex-row md:items-center md:justify-between lg:p-12">
                <div class="flex items-start gap-5">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-[#4CAF50] shadow-sm"><svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg></span>
                    <div><p class="text-sm font-bold uppercase tracking-[0.16em] text-[#278e61]">Your privacy matters</p><h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Your data is safe with us.</h2><p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">We collect minimal personal information and use it solely for membership management and communication. We never sell your data.</p><a href="{{ route('privacy') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-[#0277BD] transition-all duration-300 hover:gap-3 hover:text-[#4CAF50]">Read our full privacy notice <span aria-hidden="true">→</span></a></div>
                </div>
                <a href="{{ route('registration.individual') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#4CAF50] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-green-900/10 transition-all duration-300 hover:-translate-y-0.5 hover:bg-green-600 hover:shadow-xl">Join KYBN today</a>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900 px-4 py-10 text-gray-300 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div><a href="{{ route('home') }}" class="inline-flex" aria-label="KYBN home"><img src="{{ asset('images/kybn-logo.png') }}" alt="KYBN Logo" class="h-16 w-auto object-contain brightness-0 invert"></a><p class="mt-2 text-sm text-gray-400">© 2026 Kenyan Youth Biodiversity Network</p></div>
            <nav class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm" aria-label="Footer navigation"><a href="{{ route('privacy') }}" class="transition-all duration-300 hover:text-white">Privacy</a><a href="/admin" class="transition-all duration-300 hover:text-white">Admin Login</a><a href="mailto:contact@example.org" class="transition-all duration-300 hover:text-white">Contact Us</a></nav>
        </div>
    </footer>
</body>
</html>
