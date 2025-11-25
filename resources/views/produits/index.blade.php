@extends('layout.app')
@section('content')

<div class="col-6 m-5 mx-auto">
<h1 class="text-center bg-info rounded-5">Liste des produits</h1>
    <a href="{{ route('produits.create') }}" class="btn mb-3 btn-outline-primary">Ajouter un produit</a>
    <table class="table table-bordered ">
        <thead class="text-center">
            <tr>
                <th >N<sup>0</sup></th>
                <th >nom</th>
                <th >Prix</th>
                <th >Description</th>
                <th >Bouton</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @foreach ($produits as $produit)

            <tr>

                <th scope="row">{{$produit->id}}</th>
                <td>{{$produit->nom}}</td>
                <td>{{$produit->prix}}</td>
                <td>{{$produit->descriptions}}</td>
                 <td>
                    <a href="{{ route('produits.detail',$produit->id) }}" class="btn btn-outline-primary">Detail</a>
                 </td>
            </tr>

            @endforeach

        </tbody>
    </table>
</div>

@endsection


