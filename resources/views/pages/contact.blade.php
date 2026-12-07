@extends('layouts.public')
@section('title','Contact Us')

@section('content')
   <section class="pt-32 pb-24 bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-900">Contact Us</h1>
            <p class="mt-4 text-lg text-gray-600">Please complete the form below with any questions regarding mentorships, student and mentor applications, or partnering with us.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 sm:p-10 space-y-6">
            @csrf
            
            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">First Name *</label>
                    <input type="text" name="name" required class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address *</label>
                    <input type="email" name="email" required class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                <select name="subject" class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Select a topic...</option>
                    <option value="Mentor Application">Mentor Application</option>
                    <option value="Student Application">Student Application</option>
                    <option value="Partnership">Partnership Inquiry</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Message *</label>
                <textarea name="message" rows="6" required class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500"></textarea>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-brand-600 text-white px-8 py-3.5 rounded-lg font-bold hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                Send Message
            </button>
        </form>
    </div>
</section>
@endsection