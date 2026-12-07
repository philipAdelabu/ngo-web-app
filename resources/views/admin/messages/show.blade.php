@extends('layouts.admin')
@section('heading','Message')
@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-3xl space-y-4">
    <div><strong>From:</strong> {{ $message->name }} &lt;{{ $message->email }}&gt;</div>
    <div><strong>Subject:</strong> {{ $message->subject ?? '—' }}</div>
    <div><strong>Received:</strong> {{ $message->created_at->format('M d, Y H:i') }}</div>
    <hr>
    <p class="whitespace-pre-line text-gray-700 leading-relaxed">{{ $message->message }}</p>
    <div class="flex gap-3 pt-4">
        <a href="mailto:{{ $message->email }}" class="bg-brand-600 text-white px-4 py-2 rounded-lg text-sm">Reply via Email</a>
        <form action="{{ route('admin.messages.destroy',$message) }}" method="POST" onsubmit="return confirm('Delete?')">
            @csrf @method('DELETE')
            <button class="text-red-600 text-sm hover:underline">Delete</button>
        </form>
    </div>
</div>
@endsection