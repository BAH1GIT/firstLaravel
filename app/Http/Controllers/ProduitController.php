<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $produits = Produit::all();
    //    var_dump($produits);
       return view("produits.index", compact("produits"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return view('produits.formulaire');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $produit=new Produit;
        $produit->nom=$request->nom;
        $produit->prix=$request->prix;
        $produit->descriptions=$request->descriptions;
        $produit->save();
        return redirect(route('produits.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        return view('produits.detail',compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        //
    }
}
