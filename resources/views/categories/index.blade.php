@extends('layout.app')
@section('content')

<div class="col-6 m-5 mx-auto">
    <h1 class="text-center bg-info rounded-5">categorie // index</h1>
    <a href="{{ route('categories.create') }}" class="btn mb-3 btn-outline-primary">Ajouter une categorie</a>
    <table class="table table-bordered ">
        <thead class="text-center">
            <tr>
                <th>N<sup>0</sup></th>
                <th>Libele</th>
                <th>Description</th>
                <th>Bouton</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @foreach ($categories as $categorie)

            <tr>

                <th scope="row">{{$categorie->id}}</th>
                <td>{{$categorie->libele}}</td>
                <td>{{$categorie->description}}</td>
                <td>
                    <a href="{{ route('categories.detail',$categorie->id) }}" class="btn btn-outline-primary">Detail</a>
                 </td>
            </tr>

            @endforeach

        </tbody>
    </table>
</div>

@endsection