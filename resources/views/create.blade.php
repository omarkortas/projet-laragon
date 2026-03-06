@extends('template')

@section('contenu')

<h2 class="mb-4">Créer un film</h2>

{{-- Affichage des erreurs --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="post" action="{{ route('films.store') }}">
    @csrf

    {{-- Titre --}}
    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text"
               name="titre"
               class="form-control"
               value="{{ old('titre') }}">
    </div>

    {{-- Année de sortie --}}
    <div class="mb-3">
        <label class="form-label">Année de sortie</label>
        <input type="number"
               name="anneesortie"
               class="form-control"
               value="{{ old('anneesortie') }}">
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="4">{{ old('description') }}</textarea>
    </div>

    {{-- Durée --}}
    <div class="mb-3">
        <label class="form-label">Durée (en minutes)</label>
        <input type="number"
               name="duree"
               class="form-control"
               value="{{ old('duree') }}">
    </div>

    {{-- Catégorie --}}
    <div class="mb-3">
        <label class="form-label">Catégorie</label>
        <select name="categorie_id" class="form-select">
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}"
                    {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Bouton --}}
    <button type="submit" class="btn btn-success">
        Créer
    </button>

    <a href="{{ route('films.index') }}"
       class="btn btn-secondary ms-2">
        Retour à la liste
    </a>

</form>

@endsection