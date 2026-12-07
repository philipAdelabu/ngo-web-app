@extends('layouts.admin')
@section('heading', $title)

@section('content')
<form method="POST" 
      action="{{ $item->exists ? route('admin.content.update', [$resource, $item->id]) : route('admin.content.store', $resource) }}" 
      enctype="multipart/form-data" 
      class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5 max-w-3xl">
    @csrf
    @if($item->exists) @method('PUT') @endif

    {{-- Loop through the model's fillable attributes to build fields --}}
    @foreach($item->getFillable() as $field)
        @if(in_array($field, ['slug', 'created_at', 'updated_at', 'page_id', 'order'])) @continue @endif

        <div>
            <label class="text-sm font-medium capitalize">{{ str_replace('_', ' ', $field) }}</label>
            
            {{-- Handle different input types --}}
            @if(in_array($field, ['description', 'body', 'bio', 'excerpt', 'answer', 'summary', 'message']))
                <textarea name="{{ $field }}" rows="6" class="mt-1 w-full rounded-lg border-gray-300 tinymce">{{ old($field, $item->$field) }}</textarea>
            
            @elseif(in_array($field, ['is_published', 'is_active', 'is_featured', 'is_anonymous']))
                <div class="mt-2">
                    <input type="hidden" name="{{ $field }}" value="0">
                    <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $item->$field)) class="rounded">
                </div>
            
            @elseif(Str::endsWith($field, '_image') || $field === 'image' || $field === 'photo' || $field === 'logo' || $field === 'file_path')
                <input type="file" name="{{ $field }}" class="mt-1 block w-full text-sm">
                @if($item->$field)
                    <div class="mt-2 text-sm text-brand-600">Current: <a href="{{ Storage::url($item->$field) }}" target="_blank" class="underline">View File</a></div>
                @endif
            
            @elseif(in_array($field, ['amount', 'order', 'year', 'rating']))
                <input type="number" name="{{ $field }}" value="{{ old($field, $item->$field) }}" class="mt-1 w-full rounded-lg border-gray-300">
            
            @elseif(in_array($field, ['starts_at', 'ends_at', 'published_on', 'published_at']))
                <input type="datetime-local" name="{{ $field }}" value="{{ old($field, $item->$field ? $item->$field->format('Y-m-d\TH:i') : '') }}" class="mt-1 w-full rounded-lg border-gray-300">
            
            @elseif($field === 'type' || $field === 'category')
                <input type="text" name="{{ $field }}" value="{{ old($field, $item->$field) }}" class="mt-1 w-full rounded-lg border-gray-300">
            
            @else
                <input type="text" name="{{ $field }}" value="{{ old($field, $item->$field) }}" class="mt-1 w-full rounded-lg border-gray-300">
            @endif
        </div>
    @endforeach

    <div class="flex gap-3 pt-4 border-t">
        <button class="bg-brand-600 text-white px-5 py-2.5 rounded-lg hover:bg-brand-700">Save</button>
        <a href="{{ route('admin.content.index', $resource) }}" class="px-5 py-2.5 rounded-lg border">Cancel</a>
    </div>
</form>

<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({ selector: 'textarea.tinymce', height: 400, menubar:false });
</script>
@endsection