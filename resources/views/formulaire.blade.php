@extends('template')

@section('titre', 'Quel est votre prénom ?')

@section('contenu')
<div class="container mt-4">
    <form action="{{ url('form') }}" method="POST">
        @csrf
        <label for="prenom">Entrez votre prénom :</label>
        <input type="text" name="prenom" id="prenom" class="form-control mb-2">
        <input type="submit" value="Envoyer !" class="btn btn-primary">
    </form>
</div>
@endsection
