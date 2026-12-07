@extends('layouts.admin')
@section('heading','Programs')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.programs.create') }}" class="bg-brand-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-brand-700">+ New Program</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="text-left px-4 py-3">Image</th>
                <th class="text-left px-4 py-3">Title</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Order</th>
                <th class="text-right px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($programs as $p)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3">
                    @if($p->image)
                        <img src="{{ Storage::url($p->image) }}" class="h-10 w-16 object-cover rounded">
                    @endif
                </td>
                <td class="px-4 py-3 font-medium">{{ $p->title }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-1 rounded {{ $p->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $p->is_active ? 'Active' : 'Draft' }}
                    </span>
                </td>
                <td class="px-4 py-3">{{ $p->order }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('admin.programs.edit',$p) }}" class="text-brand-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.programs.destroy',$p) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">{{ $programs->links() }}</div>
</div>
@endsection