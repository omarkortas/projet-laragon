@extends('template')

@section('titre', 'Accueil')

@section('contenu')
<div class="container mt-5">
    <h1>Bonjour {{ $votrenom }}</h1>
</div>
@endsection
