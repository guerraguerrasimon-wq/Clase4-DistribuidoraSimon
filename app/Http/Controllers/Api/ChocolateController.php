<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChocolateRequest;
use App\Http\Requests\UpdateChocolateRequest;
use App\Http\Resources\ChocolateResource;
use App\Models\Chocolate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChocolateController extends Controller
{
    /**
     * Display a paginated listing of chocolates with optional filters.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->integer('per_page', 10);
        $perPage = max(1, min($perPage, 100));

        $query = Chocolate::query()->orderByDesc('id');

        if ($request->filled('nombre')) {
            $nombre = (string) $request->query('nombre');
            $query->where('nombre', 'like', '%'.$nombre.'%');
        }

        // Alias "buscar" para búsqueda por nombre
        if ($request->filled('buscar')) {
            $buscar = (string) $request->query('buscar');
            $query->where('nombre', 'like', '%'.$buscar.'%');
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', (string) $request->query('tipo'));
        }

        if ($request->filled('precio_max')) {
            $precioMax = $request->query('precio_max');
            if (is_numeric($precioMax)) {
                $query->where('precio', '<=', (float) $precioMax);
            }
        }

        if ($request->has('disponible') && $request->query('disponible') !== '') {
            $disponible = filter_var($request->query('disponible'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($disponible !== null) {
                $query->where('disponible', $disponible);
            }
        }

        return ChocolateResource::collection($query->paginate($perPage)->withQueryString());
    }

    /**
     * Store a newly created chocolate.
     */
    public function store(StoreChocolateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $chocolate = Chocolate::create($data);

        return (new ChocolateResource($chocolate))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified chocolate.
     */
    public function show(Chocolate $chocolate): ChocolateResource
    {
        return new ChocolateResource($chocolate);
    }

    /**
     * Update the specified chocolate.
     */
    public function update(UpdateChocolateRequest $request, Chocolate $chocolate): ChocolateResource
    {
        $data = $request->validated();
        $chocolate->fill($data);
        $chocolate->save();

        return new ChocolateResource($chocolate);
    }

    /**
     * Remove the specified chocolate.
     */
    public function destroy(Chocolate $chocolate): JsonResponse
    {
        $chocolate->delete();

        return response()->json([
            'message' => 'Chocolate eliminado correctamente.',
        ], 200);
    }
}
