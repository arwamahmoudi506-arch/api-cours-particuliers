<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexLeconRequest;
use App\Http\Resources\LeconResource;
use App\Models\Lecon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LeconController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexLeconRequest $request): AnonymousResourceCollection
    {
        $perPage = (int) ($request->validated('per_page') ?? 10);

        $lecons = Lecon::with('user', 'matiere', 'niveaux')
            ->when($request->validated('matiere'), fn (Builder $query, string $slug) => $query->whereRelation('matiere', 'slug', $slug))
            ->orderBy('date_debut')
            ->paginate($perPage)
            ->withQueryString();

        return LeconResource::collection($lecons);
    }

    /**
     * Display the specified resource.
     */
    public function show(Lecon $lecon): LeconResource
    {
        return new LeconResource($lecon->load('user', 'matiere', 'niveaux'));
    }
}
