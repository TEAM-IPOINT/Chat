<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class VendorController extends Controller
{
    /**
     * Mandatory documents required from every vendor.
     */
    private const REQUIRED_DOCUMENTS = [
        'cac_certificate',
        'government_id',
        'proof_of_address',
        'tax_document',
        'business_photo',
    ];

    /**
     * Display all registered vendors.
     */
    public function index(Request $request)
    {
        $query = VendorProfile::query()
            ->with(['user:id,name,email', 'stores'])
            ->withCount('documents');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('business_email', 'like', "%{$search}%")
                    ->orWhere('business_phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'verification_status',
                $request->input('status')
            );
        }

        $vendors = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => VendorProfile::count(),

            'pending' => VendorProfile::where(
                'verification_status',
                VendorProfile::STATUS_PENDING
            )->count(),

            'approved' => VendorProfile::where(
                'verification_status',
                VendorProfile::STATUS_APPROVED
            )->count(),

            'rejected' => VendorProfile::where(
                'verification_status',
                VendorProfile::STATUS_REJECTED
            )->count(),

            'suspended' => VendorProfile::where(
                'verification_status',
                VendorProfile::STATUS_SUSPENDED
            )->count(),
        ];

        return Inertia::render('Admin/Vendors/Index', [
            'vendors' => $vendors,
            'statistics' => $statistics,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    /**
     * Display a vendor profile.
     */
    public function show(VendorProfile $vendor)
    {
        $vendor->load([
            'user:id,name,email',
            'stores',
            'documents',
            'verifier:id,name',
        ]);

        return Inertia::render('Admin/Vendors/Show', [
            'vendor' => $vendor,
        ]);
    }

    /**
     * Approve a vendor only after all mandatory documents are approved.
     */
    public function approve(VendorProfile $vendor)
    {
        abort_unless(
            auth()->user()->can('vendors.approve'),
            403
        );

        if ($vendor->verification_status === VendorProfile::STATUS_SUSPENDED) {
            return back()->withErrors([
                'vendor' => 'A suspended vendor cannot be approved directly.',
            ]);
        }

        $vendor->load('documents');

        $missingDocuments = [];
        $unapprovedDocuments = [];

        foreach (self::REQUIRED_DOCUMENTS as $documentType) {
            $document = $vendor->documents
                ->firstWhere('document_type', $documentType);

            if (!$document) {
                $missingDocuments[] = $documentType;
                continue;
            }

            if ($document->verification_status !== 'approved') {
                $unapprovedDocuments[] = $documentType;
            }
        }

        if (!empty($missingDocuments) || !empty($unapprovedDocuments)) {
            $messages = [];

            if (!empty($missingDocuments)) {
                $messages[] = 'Missing documents: ' .
                    implode(', ', $missingDocuments);
            }

            if (!empty($unapprovedDocuments)) {
                $messages[] = 'Documents not yet approved: ' .
                    implode(', ', $unapprovedDocuments);
            }

            return back()->withErrors([
                'vendor' => 'Vendor approval blocked. ' .
                    implode('. ', $messages),
            ]);
        }

        DB::transaction(function () use ($vendor) {
            $vendor->update([
                'verification_status' => VendorProfile::STATUS_APPROVED,
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'verification_notes' => null,
                'rejection_reason' => null,
                'is_active' => true,
                'suspended_at' => null,
                'suspension_reason' => null,
            ]);
        });

        return back()->with(
            'success',
            'Vendor approved successfully. All five mandatory documents have been verified.'
        );
    }

    /**
     * Reject a vendor application.
     */
    public function reject(Request $request, VendorProfile $vendor)
    {
        abort_unless(
            auth()->user()->can('vendors.reject'),
            403
        );

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        $vendor->update([
            'verification_status' => VendorProfile::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'is_active' => false,
        ]);

        return back()->with(
            'success',
            'Vendor application rejected.'
        );
    }

    /**
     * Suspend an approved vendor.
     */
    public function suspend(Request $request, VendorProfile $vendor)
    {
        abort_unless(
            auth()->user()->can('vendors.suspend'),
            403
        );

        $validated = $request->validate([
            'suspension_reason' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ]);

        if ($vendor->verification_status !== VendorProfile::STATUS_APPROVED) {
            return back()->withErrors([
                'vendor' => 'Only approved vendors can be suspended.',
            ]);
        }

        $vendor->update([
            'verification_status' => VendorProfile::STATUS_SUSPENDED,
            'suspension_reason' => $validated['suspension_reason'],
            'suspended_at' => now(),
            'is_active' => false,
        ]);

        return back()->with(
            'success',
            'Vendor suspended successfully.'
        );
    }
}
