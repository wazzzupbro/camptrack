<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Equipment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RentalController extends Controller
{
    // Menampilkan form penyewaan
    public function create($id)
    {
        $equipment = Equipment::findOrFail($id);

        return view('rentals.create', compact('equipment'));
    }

    // Menyimpan pengajuan penyewaan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
            'equipment_id' => 'required|exists:equipment,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $equipment = Equipment::where(
                    'id',
                    $validated['equipment_id']
                )->lockForUpdate()->firstOrFail();

                if ($validated['jumlah'] > $equipment->stock) {
                    throw new \Exception(
                        'Stok perlengkapan tidak mencukupi.'
                    );
                }

                $mulai = Carbon::parse(
                    $validated['tanggal_mulai']
                );

                $selesai = Carbon::parse(
                    $validated['tanggal_selesai']
                );

                $hari = $mulai->diffInDays($selesai) + 1;

                $total = $hari
                    * $validated['jumlah']
                    * $equipment->price_per_day;

                Rental::create([
                    'nama_penyewa' => $validated['nama_penyewa'],
                    'no_whatsapp' => $validated['no_whatsapp'],
                    'equipment_id' => $equipment->id,
                    'tanggal_mulai' => $validated['tanggal_mulai'],
                    'tanggal_selesai' => $validated['tanggal_selesai'],
                    'jumlah' => $validated['jumlah'],
                    'total_harga' => $total,
                    'status' => 'Menunggu',
                ]);

                $equipment->decrement(
                    'stock',
                    $validated['jumlah']
                );
            });

            return redirect('/perlengkapan')
                ->with('success', 'Pengajuan penyewaan berhasil!');

        } catch (\Exception $e) {

            return back()
                ->withErrors([
                    'jumlah' => $e->getMessage()
                ])
                ->withInput();
        }
    }

    // Menampilkan riwayat penyewaan
    public function riwayat()
    {
        $rentals = Rental::with('equipment')
            ->latest()
            ->get();

        return view('rentals.riwayat', compact('rentals'));
    }
}
