@extends('layouts.admin')
@section('title', $item->exists ? 'Edit categorie' : 'Add categorie')
@section('content')
<form method="POST" action="{{ $item->exists ? route('categories.update',$item) : route('categories.store') }}" enctype="multipart/form-data">
@csrf
@if($item->exists) @method('PUT') @endif

<label for="name">Category name</label><input id="name" name="name" required value="{{ old('name',$item->name) }}">
@error('name')<p class="error">{{ $message }}</p>@enderror
<label for="image">Image (JPG, PNG, WEBP, max 2 MB)</label>
@if($item->image)<img class="thumb" id="preview" src="{{ asset('storage/'.$item->image) }}" alt="Current image">@else<img class="thumb" id="preview" alt="Image preview" hidden>@endif
<input type="file" id="image" name="image" accept="image/*">
@error('image')<p class="error">{{ $message }}</p>@enderror
@if($item->image)<label><input type="checkbox" name="remove_image" value="1"> Remove current image</label>@endif
<script>
document.getElementById('image').addEventListener('change',event=>{
    const file=event.target.files[0]; if (!file) return;
    const image=document.getElementById('preview');
    if (image.dataset.objectUrl) URL.revokeObjectURL(image.dataset.objectUrl);
    image.dataset.objectUrl=URL.createObjectURL(file);
    image.src=image.dataset.objectUrl; image.hidden=false;
});
</script>

<p><button class="btn">Save</button> <a class="btn ghost" href="{{ route('categories.index') }}">Cancel</a></p>
</form>
@endsection
