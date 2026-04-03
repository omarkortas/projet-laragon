<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        return response()->json(Film::with('categorie')->get());
    }

    public function show($id)
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json($film);
    }

    public function store(Request $request)
    {
        $film = Film::create($request->all());

        return response()->json($film, 201);
    }

    public function update(Request $request, $id)
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $film->update($request->all());

        return response()->json($film);
    }

    public function destroy($id)
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $film->delete();

        return response()->json(['message' => 'Deleted']);
    }
}