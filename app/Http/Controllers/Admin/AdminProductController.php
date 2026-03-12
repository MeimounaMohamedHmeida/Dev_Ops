<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{

    public function index()
    {
        $products = Product::all();
        return view('admin.index', compact('products'));
    }
    public  function show(Product $id)
    {
        return view('admin.show', ['product' => $id]);
    }
    public  function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048', // max 2 Mo
        ]);
        $product = new Product();
        $product->name = $request->name;
        $product->category = $request->category;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $product->image = $path;
        }


        $product->save();

        return redirect()->route('admin.index')
            ->with('success', 'Le produit ' . $product->name . ' a été ajouté avec succès');
    }
    public  function edit(Product $id)
    {

        return view('admin.edit', ['product' => $id]);
    }
    public  function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $product->image = $path;
        }

        $product->name = $request->name;
        $product->category = $request->category;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;

        $product->save();

        return redirect()->route('admin.show', $product->id);
    }
    public  function destroy($id)
    {
        $singlePostFromDB = Product::find($id);
        $singlePostFromDB->delete();
        //si on veut supprimer un colums seulment comme title  Post(li hew model)::where ('title','PHP')->delete();
        return to_route('admin.index', $id);
    }
    public function invoice($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.invoice', compact('product'));
    }
}
