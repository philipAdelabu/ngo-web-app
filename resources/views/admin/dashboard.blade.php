@extends('layouts.admin')
@section('heading','Dashboard')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 mb-6">
    @foreach([
        ['Programs',$programs,'brand'],
        ['Mentors',$mentors,'emerald'],
        ['Testimonials',$testimonials,'amber'],
        ['Partners',$partners,'indigo'],
        ['Posts',$posts,'pink'],
        ['Unread Msgs',$messages,'red'],
    ] as [$label,$count,$color])
    <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
        <div class="text-xs uppercase tracking-wider text-gray-500">{{ $label }}</div>
        <div class="text-2xl font-bold text-{{$color}}-600 mt-1">{{ $count }}</div>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="p-4 border-b font-semibold">Recent Messages</div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr><th class="text-left px-4 py-2">Name</th><th class="text-left px-4 py-2">Email</th><th class="text-left px-4 py-2">Subject</th><th class="text-right px-4 py-2">Action</th></tr>
        </thead>
        <tbody>
            @forelse($recentMessages as $m)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $m->name }}</td>
                <td class="px-4 py-2">{{ $m->email }}</td>
                <td class="px-4 py-2">{{ $m->subject }}</td>
                <td class="px-4 py-2 text-right"><a href="{{ route('admin.messages.show',$m) }}" class="text-brand-600 hover:underline">View</a></td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-4 text-center text-gray-500">No messages yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection