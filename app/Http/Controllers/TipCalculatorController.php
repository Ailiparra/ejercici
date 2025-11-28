<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TipCalculatorController extends Controller
{
    public function index()
    {
        return view('tips.index');
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0',
            'porcentaje' => 'required|numeric|min:0|max:100'
        ]);

        $monto = $request->monto;
        $porcentaje = $request->porcentaje;
        $propina = $monto * ($porcentaje / 100);
        $total = $monto + $propina;

        return view('tips.index', compact('monto', 'porcentaje', 'propina', 'total'));
    }
}
