<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    /**
     * Public certification listing.
     */
    public function index()
    {
        $this->authorize('viewAny', Certification::class);

        return Certification::with([
            'product',
            'certificationBody',
        ])->latest()->paginate(20);
    }

    /**
     * Certifier creates a certification.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Certification::class);

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'certification_body_id' => 'required|exists:certification_bodies,id',
            'certificate_number' => 'nullable|string|max:255',
            'issued_at' => 'required|date',
            'expires_at' => 'required|date|after:issued_at',
            'notes' => 'nullable|string',
        ]);

        $data['status'] = 'active';
        $data['created_by'] = $request->user()->id;

        return Certification::create($data);
    }

    /**
     * Certifier or admin updates certification.
     */
    public function update(Request $request, Certification $certification)
    {
        $this->authorize('update', $certification);

        $data = $request->validate([
            'certificate_number' => 'nullable|string|max:255',
            'expires_at' => 'sometimes|date|after:issued_at',
            'notes' => 'nullable|string',
            'status' => 'in:active,expired,revoked',
        ]);

        $certification->update($data);

        return $certification;
    }

    /**
     * Admin-only certification deletion (rare).
     */
    public function destroy(Certification $certification)
    {
        $this->authorize('delete', $certification);

        $certification->delete();

        return response()->noContent();
    }
}