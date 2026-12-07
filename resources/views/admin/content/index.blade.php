@extends('layouts.admin')
@section('heading', $title)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">{{ $title }}</h2>
    <a href="{{ route('admin.content.create', $resource) }}" class="bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-700">+ Add New</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="text-left px-4 py-3">Title/Name</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-right px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr class="border-t hover:bg-gray-50">
                {{-- We try to guess the display column --}}
                <td class="px-4 py-3 font-medium">{{ $item->title ?? $item->name ?? $item->question ?? 'Item #'.$item->id }}</td>
                <td class="px-4 py-3">
                    @if(isset($item->is_published) || isset($item->is_active))
                        <span class="text-xs px-2 py-1 rounded {{ ($item->is_published ?? $item->is_active) ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ ($item->is_published ?? $item->is_active) ? 'Active' : 'Draft' }}
                        </span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('admin.content.edit', [$resource, $item->id]) }}" class="text-brand-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.content.destroy', [$resource, $item->id]) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">{{ $items->links() }}</div>
</div>
@endsection