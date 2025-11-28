<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::orderBy('datetime', 'asc')->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        return view('reservations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'service' => 'required|string|max:100',
            'datetime' => 'required|date|after:now'
        ]);

        Reservation::create($request->all());
        return redirect('/reservas')->with('success', 'Reserva creada exitosamente');
    }

    public function update(Request $request, Reservation $reservation)
    {
        $reservation->status = $request->status ?? 'confirmada';
        $reservation->save();
        return redirect('/reservas');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect('/reservas');
    }
}
