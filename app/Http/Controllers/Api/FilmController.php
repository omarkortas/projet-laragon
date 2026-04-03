<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Film;
use App\Http\Resources\Film as FilmResource;

class FilmController extends Controller
{

    public function index()
    {
        return FilmResource::collection(Film::all());
    }

public function store(Request $request)
{
    $film = Film::create($request->all());
    return new FilmResource($film);
}

    public function show(Film $film)
    {
        return new FilmResource($film);
    }

    public function update(Request $request, Film $film)
    {
        $film->update($request->all());
        return new FilmResource($film);
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return response()->json(1);
    }
}