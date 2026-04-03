<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Film extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
public function toArray($request)
{
    return [
        'titre' => $this->titre,
        'anneesortie' => $this->anneesortie,
        'description' => $this->description,
        'duree' => $this->duree,

        'categorie' => [
            'id' => $this->categorie->id,
            'nom' => $this->categorie->nom
        ]
    ];
}
}
