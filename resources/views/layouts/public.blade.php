<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4CAF50">
    <title>{{ $title ?? 'KYBN Registration' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <x-turnstile.scripts />
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="min-h-screen md:grid md:grid-cols-2">
        <aside class="relative isolate hidden min-h-screen overflow-hidden bg-gradient-to-br from-[#4CAF50] via-[#269b72] to-[#0277BD] px-10 py-12 text-white md:flex md:flex-col md:justify-between lg:px-16">
            <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
                <div class="absolute -left-40 top-1/4 h-[34rem] w-[34rem] rounded-full border border-white/10"></div>
                <div class="absolute -left-24 top-[30%] h-[26rem] w-[26rem] rounded-full border border-white/10"></div>
                <div class="absolute -bottom-40 -right-40 h-[34rem] w-[34rem] rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute right-12 top-20 h-40 w-40 rounded-full bg-[#FBC02D]/20 blur-3xl"></div>
            </div>
            <a href="{{ route('home') }}" class="inline-flex w-fit items-center gap-3 rounded-full border border-white/20 bg-white/10 px-4 py-2 backdrop-blur-sm" aria-label="KYBN home">
                <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-sm font-black text-[#278e61]">K</span>
                <span class="text-sm font-bold tracking-[0.18em]">KYBN</span>
            </a>
            <div class="max-w-xl py-12">
                <p class="mb-5 text-xs font-bold uppercase tracking-[0.24em] text-white/75">Kenyan Youth Biodiversity Network</p>
                <h1 class="text-4xl font-bold leading-tight tracking-tight lg:text-5xl">Join the Kenyan Youth Biodiversity Network</h1>
                <p class="mt-6 max-w-lg text-lg leading-8 text-white/85">Connect with young people protecting nature, restoring ecosystems, and shaping a thriving future for Kenya’s biodiversity.</p>
                <div class="mt-10 flex items-center gap-3 text-sm text-white/80"><span class="h-px w-10 bg-[#FBC02D]"></span><span>A stronger network. A greener future.</span></div>
            </div>
            <p class="text-xs text-white/70">&copy; {{ now()->year }} Kenyan Youth Biodiversity Network</p>
        </aside>
        <main class="flex min-h-screen flex-col bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-4 md:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-bold text-slate-800"><span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-[#4CAF50] to-[#0277BD] text-sm text-white">K</span>KYBN</a>
                <a href="{{ route('privacy') }}" class="text-sm font-medium text-[#0277BD]">Privacy</a>
            </div>
            <div class="flex flex-1 items-center justify-center px-4 py-8 sm:px-8 md:px-10 lg:px-14">
                <div class="w-full max-w-2xl">
                    @if (session('error'))<p class="mb-5 rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-600" role="alert">{{ session('error') }}</p>@endif
                    {{ $slot }}
                </div>
            </div>
            <footer class="px-4 py-5 text-center text-xs text-slate-400 md:px-8">Made for young people working for nature across Kenya.</footer>
        </main>
    </div>
    @livewireScripts
</body>
</html>
