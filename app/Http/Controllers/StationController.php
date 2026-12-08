<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function index()
    {
        $stations = Station::withTrashed()->orderBy('name')->paginate(25);
        return view('stations.index', compact('stations'));
    }

    public function create()
    {
        return view('stations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100', 'unique:stations,name'],
            'location' => ['nullable', 'string', 'max:255'],
            'active'   => ['boolean'],
        ]);

        Station::create([
            'name'     => $validated['name'],
            'location' => $validated['location'] ?? null,
            'active'   => $request->boolean('active', true),
        ]);

        return redirect()->route('stations.index')
            ->with('success', 'Station créée avec succès.');
    }

    public function edit(Station $station)
    {
        return view('stations.edit', compact('station'));
    }

    public function update(Request $request, Station $station)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100', 'unique:stations,name,' . $station->id],
            'location' => ['nullable', 'string', 'max:255'],
            'active'   => ['boolean'],
        ]);

        $station->update([
            'name'     => $validated['name'],
            'location' => $validated['location'] ?? null,
            'active'   => $request->boolean('active', true),
        ]);

        return redirect()->route('stations.index')
            ->with('success', 'Station mise à jour.');
    }

    public function destroy(Station $station)
    {
        $station->delete();
        return redirect()->route('stations.index')
            ->with('success', 'Station archivée.');
    }

    public function restore(int $id)
    {
        $station = Station::withTrashed()->findOrFail($id);
        $station->restore();
        return redirect()->route('stations.index')
            ->with('success', 'Station restaurée.');
    }
}
