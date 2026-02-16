<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['listing', 'client'])
            ->latest()
            ->paginate(20);
        
        return view('admin.bookings.index', compact('bookings'));
    }
    
    public function show($id)
    {
        $booking = Booking::with(['listing.owner', 'client'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Statut de la réservation mis à jour');
    }
    
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        
        return redirect()->route('admin.bookings.index')->with('success', 'Réservation supprimée avec succès');
    }
}
