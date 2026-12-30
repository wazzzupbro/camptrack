<?php

namespace App\Http\Controllers;

use App\Models\Equipment;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipments = Equipment::all();

        return view('equipment.index', compact('equipments'));
    }


public function show($id)
{
    $perlengkapan = \App\Models\Equipment::findOrFail($id);

    return view('equipment.show', compact('perlengkapan'));
}

}

