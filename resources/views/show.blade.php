@extends('template')

@section('contenu')

<div class="card">
    <div class="card-header">
        <h3 class="mb-0">{{ $film->titre }}</h3>
    </div>

    <div class="card-body">
        <p><strong>Année :</strong> {{ $film->anneesortie }}</p>

        <p><strong>Description :</strong></p>
        <p>{{ $film->description }}</p>

        <p><strong>Durée :</strong> {{ $film->duree }} min</p>
        <p>
  <strong>Catégorie :</strong>
  {{ $film->categorie->nom }}
</p>
    </div>

    <div class="card-footer">
        <a href="{{ route('films.index') }}" class="btn btn-secondary">
            ⬅ Retour à la liste
        </a>
    </div>
</div>

@endsection