<?php

use App\Http\Controllers\CategorieController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;

// Route::get('/', function () {
//     return view('produits.formulaire');
// });

// Route::get('test', function () {
//     return view('accueil');
// });


// Route::get('create', function () {
//     return view('produits.formulaire');
// });


Route::get('/', function(){
    return view('accueil');
});


Route::get('formCat', [CategorieController::class,'create'])->name('categories.create');
Route::get('listCat', [CategorieController::class,'index'])->name('categories.index');
Route::post('ajouCat', [CategorieController::class,'store'])->name('categories.store');
Route::get('detailCat/{categorie}', [CategorieController::class,'show'])->name('categories.detail');

Route::get('create', [ProduitController::class,'create'])->name('produits.create');
Route::get('list', [ProduitController::class,'index'])->name('produits.index');
Route::post('ajout', [ProduitController::class,'store'])->name('produits.store');
Route::get('detail/{produit}', [ProduitController::class,'show'])->name('produits.detail');

