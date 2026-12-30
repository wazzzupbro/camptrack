<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with('equipment')
            ->latest()
            ->get();

        return view('admin.rentals.index', compact('rentals'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Disetujui,Ditolak,Selesai',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {

                $rental = Rental::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $equipment = Equipment::whereKey($rental->equipment_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $statusLama = $rental->status;
                $statusBaru = $request->status;

                $lamaMengembalikanStok = in_array(
                    $statusLama,
                    ['Ditolak', 'Selesai']
                );

                $baruMengembalikanStok = in_array(
                    $statusBaru,
                    ['Ditolak', 'Selesai']
                );

                if (!$lamaMengembalikanStok && $baruMengembalikanStok) {
                    $equipment->increment('stock', $rental->jumlah);
                }

                if ($lamaMengembalikanStok && !$baruMengembalikanStok) {

                    if ($equipment->stock < $rental->jumlah) {
                        throw new \Exception('Stok tidak mencukupi.');
                    }

                    $equipment->decrement('stock', $rental->jumlah);
                }

                $rental->update([
                    'status' => $statusBaru,
                ]);
            });

            return redirect()
                ->route('admin.penyewaan.index')
                ->with('success', 'Status berhasil diperbarui!');

        } catch (\Exception $e) {

            return back()->withErrors([
                'status' => $e->getMessage()
            ]);
        }
    }
}
