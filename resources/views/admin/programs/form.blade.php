@extends('layouts.admin')
@section('heading', $program->exists ? 'Edit Program' : 'New Program')

@section('content')
<form method="POST"
      action="{{ $program->exists ? route('admin.programs.update',$program) : route('admin.programs.store') }}"
      enctype="multipart/form-data"
      class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5 max-w-3xl">
    @csrf
    @if($program->exists) @method('PUT') @endif

    <div>
        <label class="text-sm font-medium">Title</label>
        <input name="title" value="{{ old('title',$program->title) }}" required class="mt-1 w-full rounded-lg border-gray-300">
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-medium">Icon (heroicon name)</label>
            <input name="icon" value="{{ old('icon',$program->icon) }}" placeholder="e.g. academic-cap" class="mt-1 w-full rounded-lg border-gray-300">
        </div>
        <div>
            <label class="text-sm font-medium">Display Order</label>
            <input type="number" name="order" value="{{ old('order',$program->order ?? 0) }}" class="mt-1 w-full rounded-lg border-gray-300">
        </div>
    </div>

    <div>
        <label class="text-sm font-medium">Excerpt</label>
        <textarea name="excerpt" rows="2" class="mt-1 w-full rounded-lg border-gray-300">{{ old('excerpt',$program->excerpt) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-medium">Description</label>
        <textarea name="description" rows="10" class="mt-1 w-full rounded-lg border-gray-300">{{ old('description',$program->description) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-medium">Featured Image</label>
        <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm">
        @if($program->image)
            <img src="{{ Storage::url($program->image) }}" class="mt-3 h-24 rounded-lg">
        @endif
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active',$program->is_active)) class="rounded">
        Active
    </label>

    <div class="flex gap-3 pt-2">
        <button class="bg-brand-600 text-white px-5 py-2.5 rounded-lg hover:bg-brand-700">Save</button>
        <a href="{{ route('admin.programs.index') }}" class="px-5 py-2.5 rounded-lg border">Cancel</a>
    </div>
</form>

<script>
    if (window.tinymce) {
        tinymce.init({
            selector: 'textarea[name=description]',
            height: 400,
            menubar: false,
            plugins: 'link lists image code',
            toolbar: 'undo redo | bold italic | bullist numlist | link image | code'
        });
    }
</script>
@endsection