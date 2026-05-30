<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Inertia\Inertia;
use App\Models\Resident;
use App\Models\Room;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $lodge = $request->user()->lodge;
        
        $residents = Resident::whereIn('room_id', $lodge->rooms()->pluck('id'))
            ->with('room')
            ->orderBy('id', 'desc')
            ->get();
            
        return Inertia::render('Admin/Residents/Index', [
            'residents' => $residents
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'room_number' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
        ]);

        $lodge = $request->user()->lodge;

        $room = Room::firstOrCreate([
            'lodge_id' => $lodge->id,
            'room_number' => $request->room_number,
        ]);

        Resident::create([
            'room_id' => $room->id,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()->route('admin.residents.index')->with('success', 'Resident added successfully.');
    }

    public function update(Request $request, Resident $resident)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'room_number' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
        ]);

        $lodge = $request->user()->lodge;

        $room = Room::firstOrCreate([
            'lodge_id' => $lodge->id,
            'room_number' => $request->room_number,
        ]);

        $resident->update([
            'room_id' => $room->id,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()->route('admin.residents.index')->with('success', 'Resident updated successfully.');
    }

    public function destroy(Request $request, Resident $resident)
    {
        $resident->delete();
        return redirect()->route('admin.residents.index')->with('success', 'Resident deleted successfully.');
    }

    public function bulkUpload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt,pdf|max:5120',
        ]);

        $lodge = $request->user()->lodge;
        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        
        $extension = strtolower($file->getClientOriginalExtension());
        
        if ($extension === 'pdf') {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($path);
            $text = $pdf->getText();
            
            $lines = explode("\n", $text);
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                // Match Room (e.g., A1, B2) and Phone (e.g., 08012345678 or +234...)
                preg_match('/\b([A-Za-z]\d+)\b/', $line, $roomMatches);
                preg_match('/\b(0\d{9,14}|\+?\d{10,15})\b/', $line, $phoneMatches);

                if (!empty($roomMatches) && !empty($phoneMatches)) {
                    $roomNumber = strtoupper(trim($roomMatches[1]));
                    $phone = trim($phoneMatches[1]);
                    
                    // The rest is assumed to be the name
                    $name = trim(str_replace([$roomMatches[0], $phoneMatches[0]], '', $line));
                    $name = trim(preg_replace('/^[-,\s]+|[-,\s]+$/', '', $name));
                    
                    // Sanitize text to prevent malformed UTF-8 from crashing Laravel
                    $name = mb_scrub($name, 'UTF-8');
                    $name = preg_replace('/[\x00-\x1F\x7F\xA0]/u', ' ', $name);
                    $name = trim(preg_replace('/\s+/', ' ', $name));

                    $room = Room::firstOrCreate([
                        'lodge_id' => $lodge->id,
                        'room_number' => $roomNumber,
                    ]);

                    Resident::updateOrCreate(
                        ['room_id' => $room->id, 'phone_number' => $phone],
                        ['name' => empty($name) ? null : $name]
                    );
                }
            }
        } else {
            $csv = fopen($path, "r");
            while (($row = fgetcsv($csv)) !== false) {
                $roomNumber = isset($row[0]) ? trim($row[0]) : '';
                $name = isset($row[1]) ? trim($row[1]) : '';
                $phone = isset($row[2]) ? trim($row[2]) : '';
                
                if(empty($roomNumber) || empty($phone) || strtolower($roomNumber) == 'room') continue;

                $room = Room::firstOrCreate([
                    'lodge_id' => $lodge->id,
                    'room_number' => $roomNumber,
                ]);

                Resident::updateOrCreate(
                    ['room_id' => $room->id, 'phone_number' => $phone],
                    ['name' => $name]
                );
            }
            fclose($csv);
        }

        return redirect()->route('admin.residents.index')->with('success', 'Residents scanned and uploaded successfully.');
    }
}
