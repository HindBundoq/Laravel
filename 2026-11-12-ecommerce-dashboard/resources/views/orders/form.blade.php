@extends('layouts.admin')
@section('title', $item->exists ? 'Edit order' : 'Add order')
@section('content')
<form method="POST" action="{{ $item->exists ? route('orders.update',$item) : route('orders.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif

<label for="user_id">Customer</label><select id="user_id" name="user_id" required>
<option value="">Select customer</option>
@foreach($users as $user)<option value="{{ $user->id }}" @selected(old('user_id',$item->user_id)==$user->id)>{{ $user->name }} — {{ $user->email }}</option>@endforeach
</select>
@error('user_id')<p class="error">{{ $message }}</p>@enderror
<label for="status">Order status</label><select id="status" name="status">
@foreach(['pending','processing','completed','cancelled'] as $status)
<option value="{{ $status }}" @selected(old('status',$item->status ?? 'pending')===$status)>{{ ucfirst($status) }}</option>
@endforeach</select>
@error('status')<p class="error">{{ $message }}</p>@enderror
<h3>Products in this order</h3>
<p class="muted">Choose a product and quantity for each row. Unit prices are saved from the current product prices.</p>
@php
$existing = $item->exists ? $item->products->map(fn($p)=>['product_id'=>$p->id,'quantity'=>$p->pivot->quantity])->values()->all() : [];
$lines=old('items',$existing ?: [['product_id'=>'','quantity'=>1]]);
@endphp
<div id="order-lines">
@foreach($lines as $i=>$line)
<div class="actions order-line" style="margin:10px 0">
<select name="items[{{ $i }}][product_id]" required style="flex:2">
<option value="">Select product</option>
@foreach($products as $product)
<option value="{{ $product->id }}" @selected(($line['product_id'] ?? '')==$product->id)>{{ $product->name }} — {{ number_format($product->price,2) }}</option>
@endforeach</select>
<input name="items[{{ $i }}][quantity]" type="number" min="1" required value="{{ $line['quantity'] ?? 1 }}" style="flex:1">
<button type="button" class="btn danger remove-line">Remove</button>
</div>
@endforeach
</div>
@error('items')<p class="error">{{ $message }}</p>@enderror
@foreach($errors->get('items.*') as $messages)@foreach($messages as $message)<p class="error">{{ $message }}</p>@endforeach @endforeach
<button type="button" class="btn ghost" id="add-line">Add another product</button>
<script>
const lines=document.querySelector('#order-lines');
document.querySelector('#add-line').addEventListener('click',()=>{
 const row=lines.querySelector('.order-line').cloneNode(true);
 row.querySelector('select').value='';
 row.querySelector('input').value=1;
 lines.appendChild(row);
 reindex();
});
lines.addEventListener('click',event=>{
 if (!event.target.classList.contains('remove-line')) return;
 if (lines.children.length > 1) {event.target.closest('.order-line').remove();reindex();}
});
function reindex(){
 [...lines.children].forEach((row,index)=>{
   row.querySelector('select').name='items['+index+'][product_id]';
   row.querySelector('input').name='items['+index+'][quantity]';
 });
}
</script>

<p><button class="btn">Save</button> <a class="btn ghost" href="{{ route('orders.index') }}">Cancel</a></p>
</form>
@endsection
