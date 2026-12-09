<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexLeconRequest;
use App\Http\Requests\StoreLeconRequest;
use App\Http\Requests\UpdateLeconRequest;
use App\Http\Resources\LeconResource;
use App\Models\Lecon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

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

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeconRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $lecon = $request->user()->lecons()->create(Arr::except($validated, ['niveaux']));
        $lecon->niveaux()->sync($validated['niveaux'] ?? []);

        return (new LeconResource($lecon->load('user', 'matiere', 'niveaux')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLeconRequest $request, Lecon $lecon): LeconResource
    {
        $validated = $request->validated();

        $lecon->update(Arr::except($validated, ['niveaux']));

        if (array_key_exists('niveaux', $validated)) {
            $lecon->niveaux()->sync($validated['niveaux']);
        }

        return new LeconResource($lecon->load('user', 'matiere', 'niveaux'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lecon $lecon): Response
    {
        Gate::authorize('delete', $lecon);

        $lecon->delete();

        return response()->noContent();
    }
}
