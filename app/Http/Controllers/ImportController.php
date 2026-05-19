<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImportController extends Controller
{
    public function contacts(Request $request)
    {
        $this->authorize('create', Contact::class);

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        
        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle, 1000, ',');
            
            // Expected headers: first_name, last_name, email, phone, job_title
            $header = array_map('strtolower', $header);
            $header = array_map('trim', $header);

            $imported = 0;
            
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                if (count($header) !== count($data)) {
                    continue; // Skip malformed rows
                }
                
                $row = array_combine($header, $data);
                
                $validator = Validator::make($row, [
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'nullable|string|max:255',
                    'email' => 'nullable|email|max:255',
                    'phone' => 'nullable|string|max:50',
                    'job_title' => 'nullable|string|max:255',
                ]);

                if ($validator->fails()) {
                    continue; // Skip invalid rows
                }

                $validated = $validator->validated();

                Contact::create(array_merge($validated, [
                    'owner_id' => auth()->id(),
                    'team_id' => auth()->user()->team_id,
                ]));

                $imported++;
            }
            
            fclose($handle);
            
            return back()->with('success', "Import complete. {$imported} contacts imported.");
        }

        return back()->with('error', 'Unable to read the CSV file.');
    }
}
