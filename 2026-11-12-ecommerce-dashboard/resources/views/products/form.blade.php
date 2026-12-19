@extends('layouts.admin')
@section('title', $item->exists ? 'Edit product' : 'Add product')
@section('content')
<form method="POST" action="{{ $item->exists ? route('products.update',$item) : route('products.store') }}" enctype="multipart/form-data">
@csrf
@if($item->exists) @method('PUT') @endif

<label for="name">Product name</label><input id="name" name="name" required value="{{ old('name',$item->name) }}">
@error('name')<p class="error">{{ $message }}</p>@enderror
<label for="category_id">Category</label><select id="category_id" name="category_id" required>
<option value="">Select category</option>
@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$item->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select>
@error('category_id')<p class="error">{{ $message }}</p>@enderror
<label for="seller_id">Seller</label><select id="seller_id" name="seller_id" required>
<option value="">Select seller</option>
@foreach($sellers as $seller)<option value="{{ $seller->id }}" @selected(old('seller_id',$item->seller_id)==$seller->id)>{{ $seller->shop_name }} ({{ $seller->user->name }})</option>@endforeach</select>
@error('seller_id')<p class="error">{{ $message }}</p>@enderror
<label for="description">Description</label><textarea id="description" name="description" rows="3">{{ old('description',$item->description) }}</textarea>
@error('description')<p class="error">{{ $message }}</p>@enderror
<label for="price">Price</label><input id="price" name="price" type="number" min="0" step="0.01" required value="{{ old('price',$item->price) }}">
@error('price')<p class="error">{{ $message }}</p>@enderror
<label for="stock">Stock</label><input id="stock" name="stock" type="number" min="0" step="1" required value="{{ old('stock',$item->stock ?? 0) }}">
@error('stock')<p class="error">{{ $message }}</p>@enderror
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

<p><button class="btn">Save</button> <a class="btn ghost" href="{{ route('products.index') }}">Cancel</a></p>
</form>
@endsection
