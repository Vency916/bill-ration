<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Inertia\Inertia;
use App\Models\Contribution;
use App\Models\Room;
use App\Models\Payment;

class ContributionController extends Controller
{
    public function index(Request $request)
    {
        $lodge = $request->user()->lodge;
        
        $contributions = Contribution::where('lodge_id', $lodge->id)
            ->withCount('payments')
            ->orderBy('id', 'desc')
            ->get();
            
        $rooms = Room::where('lodge_id', $lodge->id)->orderBy('room_number')->get();

        return Inertia::render('Admin/Contributions/Index', [
            'contributions' => $contributions,
            'rooms' => $rooms,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'account_name' => 'nullable|string|max:255',
            'min_amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'assignment_type' => 'required|in:all,rooms',
            'selected_rooms' => 'required_if:assignment_type,rooms|array',
            'selected_rooms.*' => 'exists:rooms,id',
        ]);

        $lodge = $request->user()->lodge;

        $contribution = Contribution::create([
            'lodge_id' => $lodge->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'account_name' => $validated['account_name'],
            'min_amount' => $validated['min_amount'],
            'due_date' => $validated['due_date'],
            'assignment_type' => $validated['assignment_type'],
        ]);

        $roomsToAssign = [];
        if ($request->assignment_type === 'all') {
            $roomsToAssign = Room::where('lodge_id', $lodge->id)->get();
        } elseif ($request->assignment_type === 'rooms') {
            $roomsToAssign = Room::where('lodge_id', $lodge->id)
                ->whereIn('id', $request->selected_rooms)
                ->get();
        }

        foreach ($roomsToAssign as $room) {
            Payment::create([
                'contribution_id' => $contribution->id,
                'room_id' => $room->id,
                'status' => 'not_paid',
                'amount' => null, // Expected to be at least min_amount
            ]);
        }

        return redirect()->route('admin.contributions.index')->with('success', 'Contribution created successfully.');
    }

    public function destroy(Request $request, Contribution $contribution)
    {
        // Add auth check here if needed later, e.g. ensure contribution belongs to lodge
        $contribution->delete();
        return redirect()->route('admin.contributions.index')->with('success', 'Contribution deleted successfully.');
    }
}
