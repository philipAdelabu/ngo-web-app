@extends('layouts.public')
@section('title','Contact Us')

@section('content')
<section class="pt-32 pb-24 bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-gray-900">Contact Us</h1>
        <p class="mt-3 text-gray-600">Questions about mentorships, student or mentor applications, or partnering with us? We'd love to hear from you.</p>

        @if(session('success'))
            <div class="mt-6 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium">Name</label>
                    <input name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                    @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="text-sm font-medium">Subject</label>
                <input name="subject" value="{{ old('subject') }}" class="mt-1 w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500">
            </div>
            <div>
                <label class="text-sm font-medium">Message</label>
                <textarea name="message" rows="6" required class="mt-1 w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500">{{ old('message') }}</textarea>
                @error('message') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <button class="bg-brand-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-brand-700 transition">Send Message</button>
        </form>
    </div>
</section>
@endsection