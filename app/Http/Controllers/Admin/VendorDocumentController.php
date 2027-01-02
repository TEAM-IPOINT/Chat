<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class VendorDocumentController extends Controller
{
    /**
     * Display all submitted vendor documents.
     */
    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->can('vendor_documents.view'),
            403
        );

        $query = VendorDocument::with([
            'vendorProfile.user:id,name,email',
            'reviewer:id,name',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('document_name', 'like', "%{$search}%")
                    ->orWhere('original_filename', 'like', "%{$search}%")
                    ->orWhereHas('vendorProfile', function ($vendorQuery) use ($search) {
                        $vendorQuery->where(
                            'business_name',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'verification_status',
                $request->status
            );
        }

        $documents = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => VendorDocument::count(),

            'pending' => VendorDocument::where(
                'verification_status',
                'pending'
            )->count(),

            'approved' => VendorDocument::where(
                'verification_status',
                'approved'
            )->count(),

            'rejected' => VendorDocument::where(
                'verification_status',
                'rejected'
            )->count(),
        ];

        return Inertia::render(
            'Admin/VendorDocuments/Index',
            [
                'documents' => $documents,
                'statistics' => $statistics,
                'filters' => $request->only([
                    'search',
                    'status',
                ]),
            ]
        );
    }

    /**
     * Securely open a submitted vendor document.
     */
    public function view(VendorDocument $document)
    {
        abort_unless(
            auth()->user()->can('vendor_documents.view'),
            403
        );

        $disk = Storage::disk($document->disk);

        abort_unless(
            $disk->exists($document->file_path),
            404,
            'The requested document file could not be found.'
        );

        $filename = basename(
            $document->original_filename
        );

        return $disk->response(
            $document->file_path,
            $filename,
            [
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Approve a submitted vendor document.
     */
    public function approve(VendorDocument $document)
    {
        abort_unless(
            auth()->user()->can('vendor_documents.review'),
            403
        );

        if ($document->verification_status !== 'pending') {
            return back()->with(
                'error',
                'Only pending documents can be approved.'
            );
        }

        $document->update([
            'verification_status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_notes' => null,
        ]);

        return back()->with(
            'success',
            'Vendor document approved successfully.'
        );
    }

    /**
     * Reject a submitted vendor document.
     */
    public function reject(Request $request, VendorDocument $document)
    {
        abort_unless(
            auth()->user()->can('vendor_documents.review'),
            403
        );

        if ($document->verification_status !== 'pending') {
            return back()->with(
                'error',
                'Only pending documents can be rejected.'
            );
        }

        $validated = $request->validate([
            'review_notes' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        $document->update([
            'verification_status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'],
        ]);

        return back()->with(
            'success',
            'Vendor document rejected successfully.'
        );
    }
}
