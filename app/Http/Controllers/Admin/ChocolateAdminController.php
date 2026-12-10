<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateChocolateRequest;
use App\Models\Chocolate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChocolateAdminController extends Controller
{
    /**
     * Display a listing of chocolates for admin management.
     */
    public function index(): View
    {
        $this->authorize('admin');

        $chocolates = Chocolate::query()->orderByDesc('id')->paginate(10);

        return view('admin.chocolates.index', [
            'chocolates' => $chocolates,
        ]);
    }

    /**
     * Show the form for editing the specified chocolate (stock/fields).
     */
    public function edit(Chocolate $chocolate): View
    {
        $this->authorize('admin');

        return view('admin.chocolates.edit', [
            'chocolate' => $chocolate,
        ]);
    }

    /**
     * Update the specified chocolate (including stock quantity).
     */
    public function update(UpdateChocolateRequest $request, Chocolate $chocolate): RedirectResponse
    {
        $this->authorize('admin');

        $data = $request->validated();
        $chocolate->fill($data);
        $chocolate->save();

        return redirect()
            ->route('admin.chocolates.index')
            ->with('status', 'Chocolate actualizado correctamente.');
    }

    /**
     * Remove the specified chocolate permanently.
     */
    public function destroy(Request $request, Chocolate $chocolate): RedirectResponse
    {
        $this->authorize('admin');

        $nombre = $chocolate->nombre;

        try {
            $chocolate->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return redirect()
                ->route('admin.chocolates.index')
                ->with('error', 'No se pudo eliminar el chocolate "'.$nombre.'" porque tiene información relacionada. Revisa las restricciones antes de intentar eliminarlo.');
        }

        return redirect()
            ->route('admin.chocolates.index')
            ->with('status', 'Chocolate "'.$nombre.'" eliminado definitivamente.');
    }
}
