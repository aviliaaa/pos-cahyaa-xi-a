<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Products; //untuk memanggil model products
use App\Categories; //untuk memanggil model categorie

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Products::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      $categories = Categories::all();
      return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([ //untuk memvalidasi data
            'name'          => 'required|string|max:225', //name dapet dari creat field name
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048', //mimes untuk type data
            'status'        => 'required|in:available,unavailable',
            'categorie_id'  => 'required',
        ]);
        
        $image = null;

        if ($request->hasFile('image')){
            $image = $request->file('image')->store('products', 'public');
        }

        Products::create([
            'name'          => $request->name, //name dapet dari table 
            'description'   => $request->description, //request dapet dari name field
            'price'         => $request->price,
            'stock'         => $request->stock,
            'image'         => $image,
            'status'        => $request->status,
            'categorie_id'  => $request->categorie_id,
        ]);

        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       //
    }
}
