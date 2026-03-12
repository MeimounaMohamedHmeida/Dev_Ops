@extends('admin.post.app')

@section('title') Edit @endsection

@section('content')

<form method="POST" action="{{route('admin.update',$product->id)}}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
<label class="form-label">Name</label>
<input name="name" type="text" class="form-control" value="{{$product->name}}">
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3">{{$product->description}}</textarea>
</div>

<div class="mb-3">
<label class="form-label">Price</label>
<input name="price" type="number" class="form-control" value="{{$product->price}}">
</div>

<div class="mb-3">
<label class="form-label">Stock</label>
<input name="stock" type="number" class="form-control" value="{{$product->stock}}">
</div>

<div class="mb-3">
<label class="form-label">Category</label>
<input name="category" type="text" class="form-control" value="{{$product->category}}">
</div>

<div class="mb-3">

<label class="form-label">Current Image</label><br>

@if($product->image)
<img src="{{ asset('storage/'.$product->image) }}"
width="120"
class="img-thumbnail mb-2">
@endif

<input name="image" type="file" class="form-control">

</div>

<button class="btn btn-primary">
Update
</button>

</form>

@endsection
