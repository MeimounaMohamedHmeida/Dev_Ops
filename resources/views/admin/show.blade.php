@extends('admin.post.app')
@section('title') show @endsection
@section('content')


    <div class="card">
        <div class="card-header">
            Post Info
        </div>
        <div class="card-body">
            <h5 class="card-title">Name: {{$product['name']}}</h5>
            <p class="card-text">Description: {{$product['description']}}</p>
            <p class="card-text">Price: {{$product['price']}}</p>
            <p class="card-text">Stock: {{$product['stock']}}</p>
            <p class="card-text">Category: {{$product['category']}}</p>
            <p class="card-text">Image:
                @if($product->image)
                   <img src="{{ asset('storage/'.$product->image) }}"width="200" class="img-thumbnail">
                @endif</p>


        </div>
    </div>

@endsection

