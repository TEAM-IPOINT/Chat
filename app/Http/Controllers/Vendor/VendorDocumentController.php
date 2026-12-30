<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class VendorDocumentController extends Controller
{
    /**
     * Upload a vendor verification document.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $profile = $user->vendorProfile;

        if (!$profile) {
            return back()->withErrors([
                'document' => 'Please submit your business registration information first.',
            ]);
        }

        if ($profile->verification_status === 'approved') {
            return back()->withErrors([
                'document' => 'Your approved vendor profile cannot be modified through this upload process.',
            ]);
        }

        $validated = $request->validate([
            'document_type' => [
                'required',
                'string',
                Rule::in([
                    'cac_certificate',
                    'government_id',
                    'proof_of_address',
                    'tax_document',
                    'business_photo',
                ]),
            ],

            'document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $file = $validated['document'];

        $path = $file->store(
            'vendor-documents/' . $profile->id,
            'local'
        );

        try {
            DB::transaction(function () use ($profile, $validated, $file, $path) {
                VendorDocument::create([
                    'vendor_profile_id' => $profile->id,
                    'document_type' => $validated['document_type'],
                    'document_name' => $this->documentLabel(
                        $validated['document_type']
                    ),
                    'disk' => 'local',
                    'file_path' => $path,
                    'original_filename' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'verification_status' => VendorDocument::STATUS_PENDING,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        return back()->with(
            'success',
            'Your document was uploaded successfully and is awaiting verification.'
        );
    }

    /**
     * Delete a pending document belonging to the authenticated vendor.
     */
    public function destroy(VendorDocument $vendorDocument)
    {
        $profile = auth()->user()->vendorProfile;

        abort_unless(
            $profile && $vendorDocument->vendor_profile_id === $profile->id,
            403
        );

        if ($vendorDocument->verification_status !== VendorDocument::STATUS_PENDING) {
            return back()->withErrors([
                'document' => 'Only pending documents can be deleted.',
            ]);
        }

        Storage::disk($vendorDocument->disk)->delete(
            $vendorDocument->file_path
        );

        $vendorDocument->delete();

        return back()->with(
            'success',
            'The document was removed successfully.'
        );
    }

    /**
     * Return a readable document label.
     */
    private function documentLabel(string $type): string
    {
        return match ($type) {
            'cac_certificate' => 'CAC Certificate',
            'government_id' => 'Government-issued Identification',
            'proof_of_address' => 'Proof of Business Address',
            'tax_document' => 'Tax Identification Document',
            'business_photo' => 'Business Photograph',
            default => 'Supporting Document',
        };
    }
}
