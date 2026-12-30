<?php

namespace App\Http\Controllers\Vendor;

use App\Models\VendorDocument;
use App\Http\Controllers\Controller;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class VendorRegistrationController extends Controller
{
    /**
     * Display the vendor registration form.
     */
   public function create(): Response
{
    $existingProfile = auth()->user()
        ->vendorProfile()
        ->with('documents')
        ->first();

    return Inertia::render('Vendor/Registration', [
        'vendorProfile' => $existingProfile,
        'vendorDocuments' => $existingProfile
            ? $existingProfile->documents()->latest()->get()
            : [],
    ]);
}

    /**
     * Save vendor business information.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => [
                'nullable',
                'string',
                Rule::in([
                    'individual',
                    'sole_proprietorship',
                    'partnership',
                    'limited_company',
                    'other',
                ]),
            ],
            'business_registration_number' => [
                'nullable',
                'string',
                'max:100',
            ],
            'tax_identification_number' => [
                'nullable',
                'string',
                'max:100',
            ],
            'business_email' => ['nullable', 'email', 'max:255'],
            'business_phone' => ['required', 'string', 'max:30'],
            'alternative_phone' => ['nullable', 'string', 'max:30'],

            'country' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'lga' => ['nullable', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $profile = VendorProfile::updateOrCreate(
                ['user_id' => $user->id],
                array_merge($validated, [
                    'verification_status' => VendorProfile::STATUS_PENDING,
                    'is_active' => false,
                    'submitted_at' => now(),
                    'verified_at' => null,
                    'verified_by' => null,
                    'rejection_reason' => null,
                ])
            );

            // Remove the vendor role while verification is pending.
            // The administrator assigns the vendor role after approval.
            if ($user->hasRole('vendor')) {
                $user->removeRole('vendor');
            }
        });

        return redirect()
            ->route('vendor.registration.create')
            ->with('success', 'Your vendor application has been submitted successfully and is awaiting verification.');
    }
}
