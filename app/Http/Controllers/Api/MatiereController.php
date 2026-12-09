<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MatiereResource;
use App\Models\Matiere;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $matieres = Matiere::withCount('lecons')
            ->orderBy('nom')
            ->get();

        return MatiereResource::collection($matieres);
    }

    /**
     * Display the specified resource.
     */
    public function show(Matiere $matiere): MatiereResource
    {
        return new MatiereResource($matiere->loadCount('lecons'));
    }
}
