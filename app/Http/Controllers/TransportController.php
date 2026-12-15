<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransportRequest;
use App\Models\Citerne;
use App\Models\Station;
use App\Models\Transport;
use App\Services\FinancialCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransportController extends Controller
{
    public function __construct(private FinancialCalculator $calculator) {}

    public function index(Request $request)
    {
        $transports = Transport::with(['allocations.station', 'creator', 'citerne'])
            ->orderByDesc('date')
            ->paginate(25);

        return view('transports.index', compact('transports'));
    }

    public function create()
    {
        $stations = Station::active()->orderBy('name')->get();
        $citernes = Citerne::active()->orderBy('nom')->get();
        return view('transports.create', compact('stations', 'citernes'));
    }

    public function store(StoreTransportRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $totalAmount = 0;
            foreach ($data['allocations'] as $alloc) {
                $totalAmount += $this->calculator->calculerMontantAllocation(
                    (int) $alloc['rate_snapshot'],
                    (int) $alloc['volume']
                );
            }

            $transport = Transport::create([
                'citerne_id'   => $data['citerne_id'] ?? null,
                'date'         => $data['date'],
                'reference'    => $data['reference'] ?? null,
                'notes'        => $data['notes'] ?? null,
                'total_amount' => $totalAmount,
                'status'       => 'validated',
                'created_by'   => $request->user()->id,
                'validated_by' => $request->user()->id,
                'validated_at' => now(),
            ]);

            foreach ($data['allocations'] as $alloc) {
                $transport->allocations()->create([
                    'station_id'    => $alloc['station_id'],
                    'volume'        => (int) $alloc['volume'],
                    'rate_snapshot' => (int) $alloc['rate_snapshot'],
                    'amount'        => $this->calculator->calculerMontantAllocation(
                        (int) $alloc['rate_snapshot'],
                        (int) $alloc['volume']
                    ),
                ]);
            }
        });

        return redirect()->route('transports.index')
            ->with('success', 'Transport enregistré avec succès.');
    }

    public function show(Transport $transport)
    {
        $transport->load(['allocations.station', 'creator', 'validator']);
        return view('transports.show', compact('transport'));
    }

    public function edit(Transport $transport)
    {
        $stations = Station::active()->orderBy('name')->get();
        $citernes = Citerne::active()->orderBy('nom')->get();
        return view('transports.edit', compact('transport', 'stations', 'citernes'));
    }

    public function update(StoreTransportRequest $request, Transport $transport)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $transport) {
            $totalAmount = 0;
            foreach ($data['allocations'] as $alloc) {
                $totalAmount += $this->calculator->calculerMontantAllocation(
                    (int) $alloc['rate_snapshot'],
                    (int) $alloc['volume']
                );
            }

            $transport->update([
                'citerne_id'   => $data['citerne_id'] ?? $transport->citerne_id,
                'date'         => $data['date'],
                'reference'    => $data['reference'] ?? null,
                'notes'        => $data['notes'] ?? null,
                'total_amount' => $totalAmount,
            ]);

            $transport->allocations()->delete();

            foreach ($data['allocations'] as $alloc) {
                $transport->allocations()->create([
                    'station_id'    => $alloc['station_id'],
                    'volume'        => (int) $alloc['volume'],
                    'rate_snapshot' => (int) $alloc['rate_snapshot'],
                    'amount'        => $this->calculator->calculerMontantAllocation(
                        (int) $alloc['rate_snapshot'],
                        (int) $alloc['volume']
                    ),
                ]);
            }
        });

        return redirect()->route('transports.show', $transport)
            ->with('success', 'Transport mis à jour.');
    }

    public function validate(Transport $transport)
    {
        $transport->update([
            'status'       => 'validated',
            'validated_by' => auth()->id(),
            'validated_at' => now(),
        ]);

        return redirect()->route('transports.show', $transport)
            ->with('success', 'Transport validé.');
    }

    public function cancel(Transport $transport)
    {
        $transport->update(['status' => 'cancelled']);

        return redirect()->route('transports.show', $transport)
            ->with('success', 'Transport annulé.');
    }

    public function destroy(Transport $transport)
    {
        $transport->delete();

        return redirect()->route('transports.index')
            ->with('success', 'Transport supprimé.');
    }
}
