<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasswordGeneratorController extends Controller
{
    public function index()
    {
        return view('passwords.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'longitud' => 'required|integer|min:8|max:128',
            'mayusculas' => 'boolean',
            'minusculas' => 'boolean',
            'numeros' => 'boolean',
            'simbolos' => 'boolean'
        ]);

        $longitud = $request->longitud;
        $tipos = [];
        
        if ($request->mayusculas) $tipos[] = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        if ($request->minusculas) $tipos[] = 'abcdefghijklmnopqrstuvwxyz';
        if ($request->numeros) $tipos[] = '0123456789';
        if ($request->simbolos) $tipos[] = '!@#$%^&*()_+-=[]{}|;:,.<>?';

        if (empty($tipos)) {
            return back()->withErrors(['error' => 'Selecciona al menos un tipo de carácter']);
        }

        $chars = implode('', $tipos);
        $password = substr(str_shuffle($chars), 0, $longitud);

        return view('passwords.index', compact('password', 'longitud'));
    }
}
