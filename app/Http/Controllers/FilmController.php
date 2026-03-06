<?php

namespace App\Http\Controllers;
use App\Models\Film;
use App\Http\Requests\FilmRequest;
use Illuminate\Http\Request;
use App\Models\Categorie;

class FilmController extends Controller
{
public function index()
{
    $nom = null;
    $films = Film::paginate(5);
    $categories = Categorie::all();

    return view('index', compact('films', 'categories', 'nom'));
}

public function create()
{
    $categories = Categorie::all();
    return view('create', compact('categories'));
}

    public function store(FilmRequest $request)
    {
        Film::create($request->all());
        return redirect()->route('films.index')->with('info', 'Film créé');
    }

    public function show(Film $film)
    {
        return view('show', compact('film'));
    }

   public function edit(Film $film)
{
    $categories = Categorie::all();

    return view('edit', compact('film','categories'));
}

    public function update(FilmRequest $request, Film $film)
    {
        $film->update($request->all());
        return redirect()->route('films.index')->with('info', 'Film modifié');
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return back()->with('info', 'Film supprimé');
    }

public function find(Request $request)
{
    $films = Film::where('titre', 'like', '%'.$request->titre.'%')
                 ->paginate(5);

    $categories = Categorie::all();
    $nom = null;

    return view('index', compact('films', 'categories', 'nom'));
}
public function index2($nom)
{
    $categorie = Categorie::where('nom', $nom)->first();

    if (!$categorie) {
        abort(404);
    }

    $films = $categorie->films()->paginate(5);
    $categories = Categorie::all();

    return view('index', [
        'films' => $films,
        'categories' => $categories,
        'nom' => $nom
    ]);
}
}