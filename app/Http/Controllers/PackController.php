<?php

namespace App\Http\Controllers;

use App\Models\Pack;
use App\Models\Booking;
use Illuminate\Http\Request;

class PackController extends Controller
{
    public function index()
    {
        $packs = Pack::all();
        return view('packs', compact('packs'));
    }

    public function book(Request $request)
    {
        $booking = Booking::create([
            'pack_id' => $request->pack_id,
            'user_info' => json_encode($request->only(['client_name', 'start_date'])),
            'payment_status' => 'pending',
        ]);
        return redirect('/support')->with('message', 'Réservation enregistrée ! Contactez-nous via WhatsApp.');
    }
}
