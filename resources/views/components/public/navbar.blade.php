<header id="navbar" class="fixed top-0 inset-x-0 z-50 transition-shadow duration-300 bg-white/95 backdrop-blur-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-400 flex items-center justify-center text-white font-extrabold text-lg shadow-sm">C</div>
                <div class="leading-tight">
                    <div class="font-extrabold text-lg text-brand-900 tracking-tight">Cilknature</div>
                    <div class="text-[10px] uppercase tracking-widest text-gray-500 font-semibold">Initiative</div>
                </div>
            </a>

            {{-- DESKTOP NAV --}}
            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium text-gray-700">
                <a href="{{ route('about') }}" class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition">About</a>

                {{-- ABOUT DROPDOWN --}}
                <div class="relative" x-data="{ open:false }" @mouseenter="open=true" @mouseleave="open=false">
                    <button class="flex items-center gap-1 px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition">
                        Programs
                        <svg class="h-3.5 w-3.5 opacity-60" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms x-cloak
                         class="absolute left-0 top-full mt-2 w-72 bg-white rounded-xl shadow-xl border border-gray-100 py-2">
                        @foreach([
                            ['mission','Mission, Vision & Values'],
                            ['how-it-works','How Cilknature Works'],
                            ['impact','Student Outcomes & Impact'],
                            ['leadership','Leadership & Team'],
                            ['financials','Financials & Reports'],
                        ] as [$r,$l])
                            <a href="{{ route($r) }}" class="block px-4 py-2.5 text-sm hover:bg-brand-50 hover:text-brand-700">{{ $l }}</a>
                        @endforeach
                    </div>
                </div>

                {{-- GET INVOLVED DROPDOWN --}}
                <div class="relative" x-data="{ open:false }" @mouseenter="open=true" @mouseleave="open=false">
                    <button class="flex items-center gap-1 px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition">
                        Get Involved
                        <svg class="h-3.5 w-3.5 opacity-60" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms x-cloak
                         class="absolute left-0 top-full mt-2 w-72 bg-white rounded-xl shadow-xl border border-gray-100 py-2">
                        @foreach([
                            ['commitment','Join our Commitment'],
                            ['apply-mentorship','Apply for Mentorship'],
                            ['become-mentor','Become a Mentor'],
                            ['corporate-partnership','Corporate Partnership'],
                            ['youth-partnership','Youth Partnership'],
                        ] as [$r,$l])
                            <a href="{{ route($r) }}" class="block px-4 py-2.5 text-sm hover:bg-brand-50 hover:text-brand-700">{{ $l }}</a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('news') }}"     class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition">News</a>
                <a href="{{ route('resources') }}" class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition">Resources</a>
                <a href="{{ route('faqs') }}"      class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition">FAQs</a>
                <a href="{{ route('contact') }}"   class="px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition">Contact</a>

                <a href="{{ route('donate') }}"
                   class="ml-3 bg-accent text-white px-5 py-2.5 rounded-lg font-semibold shadow-sm hover:bg-accent-dark transition">
                   Donate
                </a>
            </nav>

            {{-- MOBILE MENU BUTTON --}}
            <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')"
                    class="lg:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- MOBILE DROPDOWN --}}
        <div id="mobileMenu" class="hidden lg:hidden pb-6 space-y-1 text-sm border-t pt-3">
            <div class="text-xs uppercase tracking-widest text-gray-400 px-3 pt-2">About</div>
            @foreach([
                ['about','Cilknature Initiative'],
                ['mission','Mission, Vision & Values'],
                ['how-it-works','How Cilknature Works'],
                ['impact','Student Outcomes & Impact'],
                ['financials','Financials & Annual Reports'],
                ['leadership','Leadership & Team'],
                ['news','News and Events'],
                ['resources','Resources'],
                ['media','Media & Press'],
            ] as [$r,$l])
                <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg hover:bg-brand-50">{{ $l }}</a>
            @endforeach

            <div class="text-xs uppercase tracking-widest text-gray-400 px-3 pt-3">Get Involved</div>
            @foreach([
                ['commitment','Join our Commitment'],
                ['apply-mentorship','Apply for Mentorship'],
                ['become-mentor','Become a Mentor'],
                ['corporate-partnership','Corporate Partnership'],
                ['youth-partnership','Youth Partnership'],
            ] as [$r,$l])
                <a href="{{ route($r) }}" class="block px-3 py-2 rounded-lg hover:bg-brand-50">{{ $l }}</a>
            @endforeach

            <div class="border-t my-2"></div>
            <a href="{{ route('faqs') }}"    class="block px-3 py-2 rounded-lg hover:bg-brand-50">FAQs</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg hover:bg-brand-50">Contact</a>
            <a href="{{ route('donate') }}"  class="block mt-2 text-center bg-accent text-white px-4 py-3 rounded-lg font-semibold">Donate</a>
        </div>
    </div>
</header>

{{-- Spacer to push content below fixed header --}}
<div class="h-16 lg:h-20"></div>

<style>[x-cloak]{display:none!important}</style>