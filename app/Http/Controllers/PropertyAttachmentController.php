<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyAttachmentController extends Controller
{
    public function index(Request $request)
    {
        $properties = Property::all();
        $query = PropertyAttachment::with('property')->orderBy('upload_date', 'desc');

        if ($request->property_id) {
            $query->where('property_id', $request->property_id);
        }

        if ($request->date) {
            $query->where('upload_date', $request->date);
        }

        $attachments = $query->paginate(20);

        return view('attachments.index', compact('properties', 'attachments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'attachments.*' => 'required|file|max:5120', // Max 5MB per file
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('property_attachments', 'public');
                
                PropertyAttachment::create([
                    'property_id' => $request->property_id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'upload_date' => now()->toDateString(),
                ]);
            }
        }

        return back()->with('success', 'Attachments uploaded successfully.');
    }

    public function destroy(PropertyAttachment $attachment)
    {
        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Attachment deleted successfully.');
    }
}
