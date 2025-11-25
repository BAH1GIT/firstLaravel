
<body>
@extends('layout.app')
@section('content')



    <div class="col-6 p-3">
        <h1>Formulaire</h1>

        <form class="bg-info p-3" method="post" action="{{route('produits.store')}}">
            @csrf  
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" placeholder="Ex:ordinateur" name="nom">
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label">Prix</label>
                <input type="text" class="form-control" id="prix" placeholder="Ex:250000" name="prix">
            </div>
             <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" class="form-control" id="description" placeholder="Ex:hp" name="descriptions">
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-outline-primary text-white fs-4">Ajouter</button>

            </div>
        </form>
    </div>
@endsection


  