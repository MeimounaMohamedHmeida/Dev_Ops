@extends('admin.post.app')

@section('content')

<div class="container mt-4">

<h2>Facture</h2>

<hr>

<p><strong>Produit :</strong> {{ $product->name }}</p>

<p><strong>Prix :</strong> {{ $product->price }} FCFA</p>

<p><strong>Quantité :</strong> 1</p>

<p><strong>Total :</strong> {{ $product->price }} FCFA</p>

<p><strong>Date :</strong> {{ now()->format('Y-m-d') }}</p>

<hr>

<a href="{{ route('admin.index') }}" class="btn btn-primary">Retour</a>

</div>

@endsection
