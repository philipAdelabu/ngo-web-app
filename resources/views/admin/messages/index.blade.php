@extends('layouts.admin')
@section('heading','Messages')
@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr><th class="text-left px-4 py-3">From</th><th class="text-left px-4 py-3">Subject</th><th class="text-left px-4 py-3">Received</th><th></th></tr>
        </thead>
        <tbody>
            @foreach($messages as $m)
            <tr class="border-t hover:bg-gray-50 {{ $m->is_read ? '' : 'bg-brand-50/40' }}">
                <td class="px-4 py-3"><div class="font-medium">{{ $m->name }}</div><div class="text-xs text-gray-500">{{ $m->email }}</div></td>
                <td class="px-4 py-3">{{ $m->subject ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $m->created_at->diffForHumans() }}</td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('admin.messages.show',$m) }}" class="text-brand-600 hover:underline">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">{{ $messages->links() }}</div>
</div>
@endsection