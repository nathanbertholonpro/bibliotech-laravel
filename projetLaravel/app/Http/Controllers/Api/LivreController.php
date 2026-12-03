<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LivreController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $livres = Livre::with(['auteur', 'categorie'])
            ->when($request->filled('categorie'), fn ($query) => $query->whereHas(
                'categorie',
                fn ($categorie) => $categorie->where('slug', $request->query('categorie')),
            ))
            ->when($request->has('disponible'), fn ($query) => $query->where(
                'disponible',
                filter_var($request->query('disponible'), FILTER_VALIDATE_BOOLEAN),
            ))
            ->orderBy('id')
            ->paginate(15);

        return LivreResource::collection($livres);
    }

    public function show(Livre $livre): LivreResource
    {
        return new LivreResource($livre->load(['auteur', 'categorie']));
    }

    public function store(LivreRequest $request): JsonResponse
    {
        $livre = Livre::create([
            ...$request->validated(),
            'disponible' => true,
        ]);

        return (new LivreResource($livre->load(['auteur', 'categorie'])))
            ->response()
            ->setStatusCode(201);
    }
}
