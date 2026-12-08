<?php

namespace App\Http\Controllers;

use App\Models\Citerne;
use Illuminate\Http\Request;

class CiterneController extends Controller
{
    public function index()
    {
        $citernes = Citerne::withTrashed()
            ->withCount('transports')
            ->orderBy('statut')
            ->orderBy('nom')
            ->get();

        return view('citernes.index', compact('citernes'));
    }

    public function create()
    {
        return view('citernes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'              => ['required', 'string', 'max:100'],
            'immatriculation'  => ['nullable', 'string', 'max:50', 'unique:citernes,immatriculation'],
            'capacite_litres'  => ['nullable', 'integer', 'min:1', 'max:999999'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ]);

        Citerne::create($data + ['statut' => 'active']);

        return redirect()->route('citernes.index')
            ->with('success', 'Citerne créée avec succès.');
    }

    public function edit(Citerne $citerne)
    {
        return view('citernes.edit', compact('citerne'));
    }

    public function update(Request $request, Citerne $citerne)
    {
        $data = $request->validate([
            'nom'              => ['required', 'string', 'max:100'],
            'immatriculation'  => ['nullable', 'string', 'max:50', 'unique:citernes,immatriculation,' . $citerne->id],
            'capacite_litres'  => ['nullable', 'integer', 'min:1', 'max:999999'],
            'statut'           => ['required', 'in:active,inactive'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ]);

        $citerne->update($data);

        return redirect()->route('citernes.index')
            ->with('success', 'Citerne mise à jour.');
    }

    public function destroy(Citerne $citerne)
    {
        if ($citerne->transports()->count() > 0) {
            $citerne->update(['statut' => 'inactive']);
            return redirect()->route('citernes.index')
                ->with('warning', 'Citerne désactivée (elle est liée à des transports existants).');
        }

        $citerne->delete();

        return redirect()->route('citernes.index')
            ->with('success', 'Citerne supprimée.');
    }

    public function restore(int $id)
    {
        $citerne = Citerne::withTrashed()->findOrFail($id);
        $citerne->restore();
        $citerne->update(['statut' => 'active']);

        return redirect()->route('citernes.index')
            ->with('success', 'Citerne restaurée.');
    }
}
