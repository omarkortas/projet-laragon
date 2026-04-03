@extends('template')

@section('contenu')

<h2>Modifier un film</h2>

<form method="post" action="{{ route('films.update', $film->id) }}">
    @csrf
    @method('PUT')

```
<div class="mb-3">
    <label class="form-label" for="titre">Titre</label>
    <input id="titre"
           type="text"
           name="titre"
           class="form-control"
           value="{{ old('titre', $film->titre) }}">
</div>

<div class="mb-3">
    <label class="form-label" for="anneesortie">Année de sortie</label>
    <input id="anneesortie"
           type="number"
           name="anneesortie"
           class="form-control"
           value="{{ old('anneesortie', $film->anneesortie) }}">
</div>

<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea id="description"
              name="description"
              class="form-control"
              rows="4">{{ old('description', $film->description) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label" for="duree">Durée (en minutes)</label>
    <input id="duree"
           type="number"
           name="duree"
           class="form-control"
           value="{{ old('duree', $film->duree) }}">
</div>

<div class="mb-3">
    <label class="form-label" for="categorie_id">Catégorie</label>

    <select id="categorie_id"
            name="categorie_id"
            class="form-select">

        @foreach($categories as $categorie)

        <option value="{{ $categorie->id }}"
        {{ old('categorie_id', $film->categorie_id) == $categorie->id ? 'selected' : '' }}>

            {{ $categorie->nom }}

        </option>

        @endforeach

    </select>
</div>

<button type="submit" class="btn btn-warning">
    Modifier
</button>
```

</form>

<br>

<a href="{{ route('films.index') }}" class="btn btn-secondary">
⬅ Retour à la liste
</a>

@endsection
 