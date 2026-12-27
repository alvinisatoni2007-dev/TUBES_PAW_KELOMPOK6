<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BiayaTetap;

class BiayaTetapController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => BiayaTetap::orderBy('nama')->get(['id', 'nama', 'nominal_bulanan']),
            'total' => (float) BiayaTetap::sum('nominal_bulanan'),
        ]);
    }

    public function show(BiayaTetap $biayaTetap)
    {
        return response()->json(['data' => $biayaTetap->only('id', 'nama', 'nominal_bulanan')]);
    }
}