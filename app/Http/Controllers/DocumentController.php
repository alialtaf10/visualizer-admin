<?php

namespace App\Http\Controllers;

use App\Models\Draft;
use App\Models\QuoteDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function generate(Draft $draft, $type)
    {
        // Placeholder for real PDF generation logic (e.g. DomPDF)
        // For now, we'll simulate it by creating a dummy file record
        
        $filename = 'documents/' . $type . '_' . $draft->id . '_' . time() . '.pdf';
        
        // Ensure directory exists
        if (!Storage::disk('public')->exists('documents')) {
            Storage::disk('public')->makeDirectory('documents');
        }

        // Create a dummy PDF content
        Storage::disk('public')->put($filename, "DUMMY PDF CONTENT FOR " . strtoupper($type) . "\nDraft ID: " . $draft->id);

        $doc = QuoteDocument::create([
            'draft_id' => $draft->id,
            'type' => $type,
            'file_path' => $filename,
            'status' => 'generated'
        ]);

        return back()->with('success', ucfirst($type) . ' document generated successfully.');
    }

    public function download(QuoteDocument $document)
    {
        return Storage::disk('public')->download($document->file_path);
    }
}
