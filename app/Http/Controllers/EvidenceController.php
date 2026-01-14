<?php

namespace App\Http\Controllers;

use App\Models\Evidence;
use Illuminate\Http\Request;

class EvidenceController extends Controller
{
    /**
     * Public evidence listing.
     */
    public function index()
    {
        $this->authorize('viewAny', Evidence::class);

        return Evidence::with('certification')->latest()->paginate(20);
    }

    /**
     * Certifier uploads evidence.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Evidence::class);

        $data = $request->validate([
            'certification_id' => 'required|exists:certifications,id',
            'type' => 'required|in:document,link,image',
            'file' => 'required_if:type,document,image|file|max:5120',
            'url' => 'required_if:type,link|url',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('evidence');
        }

        $data['uploaded_by'] = $request->user()->id;

        return Evidence::create($data);
    }

    /**
     * Uploader or admin deletes evidence.
     */
    public function destroy(Evidence $evidence)
    {
        $this->authorize('delete', $evidence);

        $evidence->delete();

        return response()->noContent();
    }
}