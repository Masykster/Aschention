<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function contacts(Request $request)
    {
        $this->authorize('viewAny', Contact::class);

        $contacts = Contact::with(['company', 'owner'])
            ->when(!auth()->user()->can('contacts.view_all'), fn($q) => $q->where('owner_id', auth()->id()))
            ->latest()
            ->get();

        $headers = [
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename=contacts.csv',
            'Expires'             => '0',
            'Pragma'              => 'public'
        ];

        $columns = ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Job Title', 'Company', 'Owner', 'Created At'];

        $callback = function() use($contacts, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->id,
                    $contact->first_name,
                    $contact->last_name,
                    $contact->email,
                    $contact->phone,
                    $contact->job_title,
                    $contact->company?->name ?? '',
                    $contact->owner?->name ?? '',
                    $contact->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
