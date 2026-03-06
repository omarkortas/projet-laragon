<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function home($nom = "World")
    {
        return view('home', ['votrenom' => $nom]);
    }

    public function create()
    {
        return view('formulaire');
    }

    public function store(Request $request)
    {
        return 'Le prénom est ' . $request->input('prenom');
    }
}
