<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Inertia\Inertia;
use App\Models\Contribution;
use App\Models\Resident;
use App\Models\Room;
use App\Models\Payment;
use Illuminate\Support\Facades\Session;

class ContributionAccessController extends Controller
{
    public function show(Contribution $contribution)
    {
        $contribution->load('lodge');
        
        $residentId = Session::get('verified_resident_for_'.$contribution->id);
        $verifiedResident = $residentId ? Resident::with('room')->find($residentId) : null;
        
        // Also get past payments for this resident and contribution
        $pastPayments = [];
        if ($verifiedResident) {
            $pastPayments = Payment::where('contribution_id', $contribution->id)
                ->where('resident_id', $verifiedResident->id)
                ->get();
        }

        return Inertia::render('Resident/Contribution/Show', [
            'contribution' => $contribution,
            'isVerified' => $verifiedResident !== null,
            'resident' => $verifiedResident,
            'pastPayments' => $pastPayments,
        ]);
    }

    public function verify(Request $request, Contribution $contribution)
    {
        $request->validate([
            'room_number' => 'required|string',
            'phone_digits' => 'required|string|size:4',
        ]);

        $roomNumber = trim($request->room_number);
        $phoneDigits = trim($request->phone_digits);

        $room = Room::where('lodge_id', $contribution->lodge_id)
                    ->where('room_number', $roomNumber)
                    ->first();

        if (!$room) {
            return back()->withErrors(['room_number' => 'Room not found in this lodge. Please check the room number.']);
        }

        $resident = Resident::where('room_id', $room->id)
            ->where('phone_number', 'like', '%'.$phoneDigits)
            ->first();

        if (!$resident) {
            return back()->withErrors(['phone_digits' => 'Verification failed. We could not match those last 4 digits to the resident of this room.']);
        }

        Session::put('verified_resident_for_'.$contribution->id, $resident->id);

        return back();
    }

    public function submitPayment(Request $request, Contribution $contribution)
    {
        $request->validate([
            'transaction_reference' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        $residentId = Session::get('verified_resident_for_'.$contribution->id);
        $resident = $residentId ? Resident::find($residentId) : null;

        if (!$resident) {
            return back()->withErrors(['auth' => 'Session expired. Please verify again.']);
        }

        Payment::create([
            'contribution_id' => $contribution->id,
            'resident_id' => $resident->id,
            'room_id' => $resident->room_id,
            'amount' => $request->amount,
            'status' => 'pending_verification',
            'transaction_reference' => $request->transaction_reference,
        ]);

        return back()->with('success', 'Payment reference submitted successfully!');
    }

    public function logout(Request $request, Contribution $contribution)
    {
        Session::forget('verified_resident_for_'.$contribution->id);
        Session::save();
        return redirect()->route('resident.contribution.show', $contribution->id);
    }
}
