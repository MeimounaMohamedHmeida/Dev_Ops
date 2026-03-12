@extends('admin.post.app')

@section('title') index @endsection
@section('content')

<div class="text-center">
    <a href="{{route('admin.create')}}" class="btn btn-success mb-3">Create Product</a>

    @if(session('success'))
<div class="bg-green-700 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
        <tr>
            <th style="width:5%">#</th>
            <th style="width:15%">Name</th>
            <th style="width:25%">Description</th>
            <th style="width:10%">Price</th>
            <th style="width:10%">Stock</th>
            <th style="width:10%">Category</th>
            <th style="width:10%">Image</th>
            <th style="width:10%">Date</th>
            <th style="width:15%">Action</th>
        </tr>
        </thead>

        <tbody>
        @foreach($products as $product)
        <tr>

            <td>{{$product->id}}</td>

            <td>{{$product->name}}</td>

            <td style="max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                {{$product->description}}
            </td>

            <td>{{$product->price}}</td>

            <td>{{$product->stock}}</td>

            <td>{{$product->category}}</td>

            <td>
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         width="70"
                         class="img-thumbnail">
                @endif
            </td>

            <td>{{$product->created_at->format('Y-m-d')}}</td>

            <td>

                <a href="{{route('admin.show',$product->id)}}" class="btn btn-info btn-sm">View</a>

                <a href="{{route('admin.edit',$product->id)}}" class="btn btn-primary btn-sm">Edit</a>


                <form style="display:inline" method="POST" action="{{route('admin.destroy',$product->id)}}" class="delete-form">
                @csrf
                @method('DELETE')
               <button class="btn btn-danger btn-sm">Delete</button>
               </form>
               <a href="{{ route('admin.invoice',$product->id) }}" class="btn btn-warning btn-sm">
               Facture
               </a>

            </td>

        </tr>
        @endforeach
        </tbody>

    </table>
</div>

@endsection
