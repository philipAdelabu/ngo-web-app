<footer class="bg-brand-900 text-brand-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-5">

            {{-- Brand --}}
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-4">
                    <div class="h-10 w-10 rounded-xl bg-white/10 flex items-center justify-center text-white font-extrabold text-lg">C</div>
                    <div class="leading-tight">
                        <div class="font-extrabold text-lg text-white">Cilknature</div>
                        <div class="text-[10px] uppercase tracking-widest text-brand-300 font-semibold">Initiative</div>
                    </div>
                </a>
                <p class="text-sm text-brand-200/80 leading-relaxed max-w-sm">
                    Bridging the gap between education and employment through structured, personalized mentorship for first-generation, low-income, and refugee students worldwide.
                </p>
                <div class="mt-5 flex gap-3">
                    <a href="#" class="h-9 w-9 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center transition" aria-label="Twitter">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                    </a>
                    <a href="#" class="h-9 w-9 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center transition" aria-label="LinkedIn">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.063 2.063 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>

            {{-- About --}}
            <div>
                <h4 class="font-semibold text-white mb-4 text-sm uppercase tracking-wider">About</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">Cilknature Initiative</a></li>
                    <li><a href="{{ route('mission') }}" class="hover:text-white transition">Mission & Values</a></li>
                    <li><a href="{{ route('how-it-works') }}" class="hover:text-white transition">How It Works</a></li>
                    <li><a href="{{ route('impact') }}" class="hover:text-white transition">Impact</a></li>
                    <li><a href="{{ route('leadership') }}" class="hover:text-white transition">Leadership</a></li>
                    <li><a href="{{ route('financials') }}" class="hover:text-white transition">Financials</a></li>
                </ul>
            </div>

            {{-- Get Involved --}}
            <div>
                <h4 class="font-semibold text-white mb-4 text-sm uppercase tracking-wider">Get Involved</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('commitment') }}" class="hover:text-white transition">Join our Commitment</a></li>
                    <li><a href="{{ route('apply-mentorship') }}" class="hover:text-white transition">Apply for Mentorship</a></li>
                    <li><a href="{{ route('become-mentor') }}" class="hover:text-white transition">Become a Mentor</a></li>
                    <li><a href="{{ route('corporate-partnership') }}" class="hover:text-white transition">Corporate Partnership</a></li>
                    <li><a href="{{ route('youth-partnership') }}" class="hover:text-white transition">Youth Partnership</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="font-semibold text-white mb-4 text-sm uppercase tracking-wider">Contact</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Us</a></li>
                    <li><a href="{{ route('faqs') }}" class="hover:text-white transition">FAQs</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-white transition">News & Events</a></li>
                    <li><a href="{{ route('resources') }}" class="hover:text-white transition">Resources</a></li>
                    <li><a href="{{ route('media') }}" class="hover:text-white transition">Media & Press</a></li>
                </ul>
                <a href="mailto:{{ setting('contact_email','hello@cilknature.org') }}"
                   class="mt-4 inline-block text-sm text-brand-300 hover:text-white">
                   {{ setting('contact_email','hello@cilknature.org') }}
                </a>
            </div>
        </div>

        <div class="mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-brand-300/70">
            <span>&copy; {{ date('Y') }} Cilknature Initiative. All rights reserved.</span>
            <div class="flex gap-5">
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Terms of Service</a>
                <a href="{{ route('donate') }}" class="text-accent font-semibold hover:text-white">Donate →</a>
            </div>
        </div>
    </div>
</footer>