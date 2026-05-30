<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Inertia\Inertia;
use App\Models\Room;
use App\Models\Resident;
use App\Models\Contribution;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $lodge = $request->user()->lodge;
        
        // Auto-create a lodge for legacy users who registered before the update
        if (!$lodge) {
            $lodge = \App\Models\Lodge::create([
                'name' => $request->user()->name . "'s Lodge",
            ]);
            $request->user()->update(['lodge_id' => $lodge->id]);
        }
        
        $stats = [
            'total_rooms' => $lodge->rooms()->count(),
            'total_residents' => Resident::whereIn('room_id', $lodge->rooms()->pluck('id'))->count(),
            'active_contributions' => $lodge->contributions()->where('due_date', '>=', now())->count(),
            'pending_verifications' => Payment::whereHas('contribution', function($query) use ($lodge) {
                $query->where('lodge_id', $lodge->id);
            })->where('status', 'pending_verification')->count(),
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats
        ]);
    }
}
