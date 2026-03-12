
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8">
        <h2 class="text-3xl font-bold text-medicalBlue mb-6">Ajouter un produit médical</h2>

        <form  method="POST" action="{{route('admin.store')}}"  enctype="multipart/form-data" >
            @csrf

            <div>
                <label class="block font-semibold mb-2">Nom du produit</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Catégorie</label>
                <input type="text" name="category" value="{{ old('category') }}"
                    class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue">
                @error('category')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Prix</label>
                <input type="number" name="price" value="{{ old('price') }}"
                    class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue">
                @error('price')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-semibold mb-2">Stock</label>
                <input type="number" name="stock" value="{{ old('stock') }}"
                    class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue">
                @error('stock')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
    <label class="block font-semibold mb-2">Image</label>
    <input type="file" name="image" id="imageInput" class="form-control">
    <div class="mt-2">
        <img id="preview" class="w-24 h-24 object-cover rounded hidden" alt="Aperçu">
    </div>
</div>




            <button type="submit"
                class="bg-medicalRed hover:bg-red-700 text-white px-6 py-3 rounded-xl font-semibold">
                Enregistrer le produit
            </button>
        </form>
    </div>
</div>
@endsection
