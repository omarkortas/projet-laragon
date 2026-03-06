@extends('template')

@section('contenu')

{{-- Message de confirmation --}}
@if(session('info'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Barre actions : créer + recherche --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('films.create') }}" class="btn btn-primary">
        Créer un film
    </a>

    <form method="get" action="{{ route('films.find') }}" class="d-flex">
        <input type="text"
               name="titre"
               class="form-control me-2"
               placeholder="Rechercher par titre">
        <button type="submit" class="btn btn-secondary">
            Rechercher
        </button>
    </form>
</div>

{{-- Filtrage par catégorie --}}
<div class="row mb-3">
    <div class="col-md-4">
        <select class="form-select"
                onchange="window.location.href=this.value">
            <option value="{{ route('films.index') }}">
                Toutes catégories
            </option>

            @foreach($categories as $categorie)
                <option
                    value="{{ route('films.categorie', $categorie->nom) }}"
                    {{ $nom == $categorie->nom ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
    </div>
</div>

{{-- Tableau des films --}}
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Catégorie</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>

    <tbody>
    @forelse($films as $film)
        <tr>
            <td>{{ $film->id }}</td>
            <td>{{ $film->titre }}</td>
            <td>{{ $film->categorie->nom }}</td>
            <td class="text-center">
                <a href="{{ route('films.show', $film->id) }}"
                   class="btn btn-info btn-sm">
                    Détails
                </a>

                <a href="{{ route('films.edit', $film->id) }}"
                   class="btn btn-warning btn-sm">
                    Modifier
                </a>

                <form action="{{ route('films.destroy', $film->id) }}"
                      method="post"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Supprimer ce film ?')">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center text-muted">
                Aucun film trouvé
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

{{-- Pagination --}}
<div class="d-flex justify-content-center">
    {{ $films->links() }}
</div>

@endsection