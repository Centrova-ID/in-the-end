@extends('layouts.app')

@section('title', 'In The End — Pre-Register Now')

@section('content')
<main class="relative min-h-screen" style="background: linear-gradient(to bottom, #050e07, #0d1f10);">
    {{-- Decorative overlay --}}
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(26,58,36,0.4)_0%,_transparent_70%)]"></div>

    {{-- Success flash --}}
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
             class="fixed top-6 left-1/2 z-50 -translate-x-1/2 max-w-lg w-full px-6 py-4 rounded-lg border border-emerald-500/60 bg-emerald-950/90 text-emerald-200 shadow-lg shadow-emerald-900/40 backdrop-blur">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <svg class="h-6 w-6 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-400 hover:text-white transition-colors">&times;</button>
            </div>
        </div>
    @endif

    <div class="relative z-10 mx-auto max-w-7xl px-4 py-10 lg:py-16">
        {{-- HERO AREA --}}
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-10 items-start">

            {{-- LEFT — Video & Package Selector (~60%) --}}
            <div class="w-full lg:w-[62%] space-y-6">
                {{-- Game Title --}}
                <div class="text-center lg:text-left">
                    <h1 class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-black tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 via-green-400 to-yellow-400 drop-shadow-lg">
                        IN THE END
                    </h1>
                    <p class="mt-2 font-rajdhani text-lg text-emerald-300/70 tracking-widest uppercase">
                        Chronicles of the Last Epoch
                    </p>
                </div>

                {{-- Video Player --}}
                <div x-data="{ playing: true }" class="relative rounded-xl overflow-hidden border border-emerald-700/30 shadow-2xl shadow-emerald-900/20">
                    {{-- Aspect ratio container --}}
                    <div class="relative w-full" style="padding-bottom:56.25%">
                        <video
                            x-ref="heroVideo"
                            class="absolute inset-0 w-full h-full object-cover"
                            autoplay muted loop playsinline
                            poster=""
                        >
                            {{-- Replace with actual trailer source --}}
                            <source src="{{ asset('videos/trailer.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>

                        {{-- Play / Pause Overlay Button --}}
                        <button
                            @click="playing = !playing; playing ? $refs.heroVideo.play() : $refs.heroVideo.pause()"
                            class="absolute bottom-4 right-4 z-20 flex items-center gap-2 px-4 py-2 rounded-lg bg-black/60 border border-emerald-500/40 text-emerald-300 backdrop-blur hover:bg-emerald-800/50 transition-all group"
                        >
                            {{-- Play icon --}}
                            <svg x-show="!playing" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            {{-- Pause icon --}}
                            <svg x-show="playing" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                            <span x-text="playing ? 'Pause' : 'Play'" class="font-rajdhani text-sm font-semibold tracking-wider uppercase"></span>
                        </button>
                    </div>
                </div>

                {{-- Packages Quick Selector --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                    <label class="font-cinzel text-sm font-semibold tracking-wider text-emerald-300 uppercase whitespace-nowrap">
                        Packages
                    </label>
                    <select
                        id="hero-package-select"
                        class="w-full sm:w-auto flex-1 rounded-lg border border-emerald-700/40 bg-[#0a1a10] px-4 py-2.5 text-sm text-emerald-100 font-rajdhani focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/50 focus:outline-none transition"
                    >
                        <option value="">— Select a package —</option>
                        @foreach ($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }} — ${{ number_format($pkg->price, 2) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- RIGHT — Pre-Registration Form (~35%) --}}
            <div class="w-full lg:w-[38%]">
                <div class="rounded-2xl border border-emerald-600/30 bg-[#0a1a10]/80 p-6 sm:p-8 shadow-2xl shadow-emerald-900/30 backdrop-blur-sm
                            ring-1 ring-emerald-500/10">

                    <h2 class="font-cinzel text-xl sm:text-2xl font-bold text-emerald-200 leading-snug mb-6">
                        Join Pre-Registration<br>
                        <span class="text-emerald-400">Alpha-Test</span> Now
                    </h2>

                    <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data>

                        @csrf

                        {{-- Select Packages --}}
                        <div>
                            <label for="package_id" class="label-style">Select Package</label>
                            <select name="package_id" id="package_id"
                                    class="input-style">
                                <option value="">— Choose —</option>
                                @foreach ($packages as $pkg)
                                    <option value="{{ $pkg->id }}" @selected(old('package_id') == $pkg->id)>
                                        {{ $pkg->name }} — ${{ number_format($pkg->price, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('package_id') <p class="error-style">{{ $message }}</p> @enderror
                        </div>

                        {{-- Name --}}
                        <div>
                            <label for="name" class="label-style">Your Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                   placeholder="Enter your name"
                                   class="input-style">
                            @error('name') <p class="error-style">{{ $message }}</p> @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="label-style">E-Mail Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   placeholder="you@example.com"
                                   class="input-style">
                            @error('email') <p class="error-style">{{ $message }}</p> @enderror
                        </div>

                        {{-- Payment --}}
                        <div>
                            <label for="payment" class="label-style">Payment</label>
                            <input type="text" name="payment" id="payment" value="{{ old('payment', 'Xsolla') }}"
                                   readonly
                                   class="input-style opacity-70 cursor-not-allowed">
                            @error('payment') <p class="error-style">{{ $message }}</p> @enderror
                        </div>

                        {{-- Captcha --}}
                        <div>
                            <label class="label-style">Captcha</label>
                            <div class="flex items-center gap-3">
                                <div class="select-none rounded-lg border border-emerald-600/40 bg-[#0d2b1a] px-4 py-2 font-mono text-lg tracking-[0.3em] text-emerald-300 shadow-inner">
                                    {{ $captcha }}
                                </div>
                                <input type="text" name="captcha" id="captcha"
                                       placeholder="Type the code"
                                       class="input-style flex-1"
                                       autocomplete="off">
                            </div>
                            @error('captcha') <p class="error-style">{{ $message }}</p> @enderror
                        </div>

                        {{-- Terms --}}
                        <div>
                            <label class="flex items-start gap-2 cursor-pointer">
                                <input type="checkbox" name="terms" value="1"
                                       class="mt-1 h-4 w-4 rounded border-emerald-700 bg-emerald-950 text-emerald-500 focus:ring-emerald-500/50"
                                       @checked(old('terms'))>
                                <span class="text-xs text-gray-400 leading-snug">
                                    By clicking this you agree to follow our
                                    <a href="{{ route('terms') }}" target="_blank"
                                       class="text-emerald-400 underline hover:text-emerald-300">term of services</a>.
                                </span>
                            </label>
                            @error('terms') <p class="error-style">{{ $message }}</p> @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="flex gap-3 pt-2">
                            <button type="submit"
                                    class="flex-1 rounded-lg bg-gradient-to-r from-emerald-600 to-green-500 px-6 py-3 font-cinzel text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-emerald-800/40 hover:from-emerald-500 hover:to-green-400 hover:shadow-emerald-700/50 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                                Apply
                            </button>
                            <a href="{{ route('home') }}"
                               class="flex-1 text-center rounded-lg border border-emerald-600/40 px-6 py-3 font-cinzel text-sm font-bold uppercase tracking-wider text-emerald-300 hover:bg-emerald-900/30 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-400/60">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</main>
@endsection
