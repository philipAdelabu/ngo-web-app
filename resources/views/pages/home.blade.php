@extends('layouts.public')

@section('content')

{{-- HERO SECTION --}}
<section class="relative pt-32 pb-20 bg-brand-50 overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-brand-100 text-brand-700 text-sm font-semibold tracking-wide mb-6">
            A global mentoring movement
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight mb-6">
            Empowering the next generation through <span class="text-brand-600">mentorship</span> and education.
        </h1>
        <p class="text-lg sm:text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto mb-10">
            We match first-generation, low-income, and refugee students with dedicated mentors who guide them into meaningful careers.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('become-mentor') }}" class="px-8 py-4 bg-brand-600 text-white font-bold rounded-lg shadow-lg hover:bg-brand-700 transition">
                Become a Mentor
            </a>
            <a href="{{ route('how-it-works') }}" class="px-8 py-4 bg-white text-brand-700 font-bold border border-brand-200 rounded-lg hover:bg-gray-50 transition">
                Explore Programs
            </a>
        </div>
    </div>
</section>

{{-- IMPACT STATS --}}
<!--
@if($stats->count())
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($stats as $stat)
            <div class="text-center bg-brand-50 rounded-2xl py-8 px-4">
                <div class="text-4xl font-extrabold text-brand-600">{{ $stat->value }}{{ $stat->suffix }}</div>
                <div class="mt-2 text-sm text-gray-600 font-medium">{{ $stat->label }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

-->

{{-- IMPACT STATS --}}
<section class="py-16 bg-white border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
            <div>
                <div class="text-5xl font-extrabold text-brand-600 mb-2">15,000+</div>
                <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Students Served</div>
            </div>
            <div>
                <div class="text-5xl font-extrabold text-brand-600 mb-2">3,000+</div>
                <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Volunteer Mentors</div>
            </div>
            <div>
                <div class="text-5xl font-extrabold text-brand-600 mb-2">90+</div>
                <div class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Countries Represented</div>
            </div>
        </div>
    </div>
</section>



{{-- PROGRAMS --}}
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto text-center mb-14">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Our Programs</h2>
            <p class="mt-4 text-gray-600">Structured mentorship that changes lives — from first contact to first job.</p>
        </div>
        <div class="grid gap-8 md:grid-cols-3">
            @forelse($programs as $program)
            <a href="{{ route('programs.show', $program) }}" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100">
                @if($program->image)
                    <div class="aspect-[16/10] overflow-hidden bg-brand-100">
                        <img src="{{ Storage::url($program->image) }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-brand-600">{{ $program->title }}</h3>
                    <p class="mt-2 text-sm text-gray-600 line-clamp-3">{{ $program->excerpt }}</p>
                    <span class="inline-flex items-center gap-1 mt-4 text-sm font-medium text-brand-600">Learn more →</span>
                </div>
            </a>
            @empty
            <p class="col-span-3 text-center text-gray-500">Programs coming soon.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-900 mb-16">Meet Our Community</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
                <div>
                    <svg class="h-8 w-8 text-brand-200 mb-4" fill="currentColor" viewBox="0 0 32 32">
                        <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z"/>
                    </svg>
                    <p class="text-gray-700 text-lg leading-relaxed italic mb-6">"{{ $t->quote }}"</p>
                </div>
                <div class="flex items-center gap-4 border-t pt-4">
                    <div class="h-12 w-12 rounded-full overflow-hidden bg-brand-100 shrink-0">
                        @if($t->photo)
                            <img src="{{ Storage::url($t->photo) }}" alt="{{ $t->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-brand-600 font-bold">{{ substr($t->name, 0, 1) }}</div>
                        @endif
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">{{ $t->name }}</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide mt-0.5">
                            {{ $t->country }} | {{ $t->role }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PARTNERS --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold text-gray-900">Our Partners</h2>
            <p class="text-gray-500 mt-2">Collaborating with organizations worldwide to bridge the opportunity gap.</p>
        </div>

        {{-- Corporate Partners --}}
        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest text-center mb-6">Corporate Partners</h3>
        <div class="flex flex-wrap justify-center gap-8 mb-16">
            @foreach($partners->where('type', 'corporate') as $partner)
                <div class="w-32 h-16 flex items-center justify-center grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition duration-300">
                    @if($partner->logo)
                        <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-full max-w-full object-contain">
                    @else
                        <span class="font-bold text-gray-700 text-lg">{{ $partner->name }}</span>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Youth Partners --}}
        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest text-center mb-6">Youth Partners</h3>
        <div class="flex flex-wrap justify-center gap-8">
            @foreach($partners->where('type', 'youth') as $partner)
                <div class="w-32 h-16 flex items-center justify-center grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition duration-300">
                    @if($partner->logo)
                        <img src="{{ Storage::url($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-full max-w-full object-contain">
                    @else
                        <span class="font-bold text-gray-700 text-lg">{{ $partner->name }}</span>
                    @endif
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- CTA --}}
<section class="py-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-brand-600 px-8 py-16 text-center">
            <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 30% 30%, #fff 0, transparent 40%), radial-gradient(circle at 70% 70%, #fde68a 0, transparent 40%)"></div>
            <div class="relative">
                <h2 class="text-3xl sm:text-4xl font-bold text-white text-balance">Ready to change a life?</h2>
                <p class="mt-3 text-brand-100">Join a global community of mentors and students building better futures together.</p>
                <a href="{{ route('contact') }}" class="mt-8 inline-block bg-white text-brand-700 px-8 py-3.5 rounded-lg font-semibold shadow-lg hover:bg-brand-50 transition">Get Involved</a>
            </div>
        </div>
    </div>
</section>

@endsection