<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Http\Resources\Categorie as CategorieResource;

class CategorieController extends Controller
{

    public function index()
    {
        return CategorieResource::collection(Categorie::all());
    }

    public function store(Request $request)
    {
        $categorie = Categorie::create($request->all());
        return new CategorieResource($categorie);
    }

    public function show(Categorie $category)
    {
        return new CategorieResource($category);
    }

    public function update(Request $request, Categorie $category)
    {
        $category->update($request->all());
        return new CategorieResource($category);
    }

    public function destroy(Categorie $category)
    {
        $category->delete();
        return response()->json(1);
    }
}