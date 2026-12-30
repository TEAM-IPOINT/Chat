
<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    vendorProfile: {
        type: Object,
        default: null,
    },

    vendorDocuments: {
    type: Array,
    default: () => [],
},
});

const submitted = ref(false);

const form = useForm({
    business_name: props.vendorProfile?.business_name ?? '',
    business_type: props.vendorProfile?.business_type ?? '',
    business_registration_number:
        props.vendorProfile?.business_registration_number ?? '',
    tax_identification_number:
        props.vendorProfile?.tax_identification_number ?? '',
    business_email: props.vendorProfile?.business_email ?? '',
    business_phone: props.vendorProfile?.business_phone ?? '',
    alternative_phone: props.vendorProfile?.alternative_phone ?? '',
    country: props.vendorProfile?.country ?? 'Nigeria',
    state: props.vendorProfile?.state ?? '',
    lga: props.vendorProfile?.lga ?? '',
    city: props.vendorProfile?.city ?? '',
    address: props.vendorProfile?.address ?? '',
    postal_code: props.vendorProfile?.postal_code ?? '',
});

const businessTypes = [
    { value: 'individual', label: 'Individual Business' },
    { value: 'sole_proprietorship', label: 'Sole Proprietorship' },
    { value: 'partnership', label: 'Partnership' },
    { value: 'limited_company', label: 'Limited Liability Company' },
    { value: 'other', label: 'Other' },
];

const submitApplication = () => {
    submitted.value = false;

    form.post('/vendor/registration', {
        preserveScroll: true,
        onSuccess: () => {
            submitted.value = true;
        },
    });
};

const documentForm = useForm({
    document_type: '',
    document: null,
});

const documentTypes = [
    { value: 'cac_certificate', label: 'CAC Certificate' },
    { value: 'government_id', label: 'Government-issued ID' },
    { value: 'proof_of_address', label: 'Proof of Business Address' },
    { value: 'tax_document', label: 'Tax Identification Document' },
    { value: 'business_photo', label: 'Business Photograph' },
];

const uploadDocument = () => {
    documentForm.post('/vendor/documents', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            documentForm.reset();
        },
    });
};

const deleteDocument = (id) => {
    if (confirm('Are you sure you want to delete this pending document?')) {
        router.delete(`/vendor/documents/${id}`, {
            preserveScroll: true,
        });
    }
};

</script>

<template>
    <Head title="Become a Vendor | PAYONDELIVERY" />

    <div class="min-h-screen bg-[#f4f7fc] text-slate-800">

        <!-- Top Navigation -->
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between px-5 lg:px-8">

                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#102b55] text-xl font-black text-white shadow-lg shadow-blue-900/20">
                        P
                    </div>

                    <div>
                        <h1 class="text-xl font-black tracking-tight text-[#102b55]">
                            PAYONDELIVERY
                        </h1>
                        <p class="text-[10px] font-bold uppercase tracking-[2px] text-slate-400">
                            Vendor Partner Portal
                        </p>
                    </div>
                </div>

                <div class="hidden items-center gap-6 md:flex">
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-700">Vendor onboarding</p>
                        <p class="text-[11px] text-slate-400">Application portal</p>
                    </div>

                    <div class="h-10 w-px bg-slate-200"></div>

                    <div class="flex items-center gap-2 text-sm font-semibold text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Secure registration
                    </div>
                </div>

            </div>
        </header>

        <!-- Hero -->
        <section class="relative overflow-hidden bg-[#102b55]">
            <div class="absolute -right-20 -top-32 h-96 w-96 rounded-full border-[50px] border-white/5"></div>
            <div class="absolute -bottom-32 right-1/4 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-5 py-12 lg:px-8 lg:py-16">
                <div class="max-w-3xl">

                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-blue-300/20 bg-white/10 px-4 py-2 text-xs font-bold text-blue-100">
                        <span class="h-2 w-2 rounded-full bg-blue-300"></span>
                        VENDOR PARTNERSHIP PROGRAM
                    </div>

                    <h2 class="text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                        Grow your business.
                        <span class="text-blue-300">Reach more customers.</span>
                    </h2>

                    <p class="mt-5 max-w-2xl text-sm leading-7 text-blue-100/80 sm:text-base">
                        Join PAYONDELIVERY and take your business online.
                        Register your business, create your store and connect
                        with customers looking for products like yours.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-6 text-sm font-semibold text-white/90">
                        <div class="flex items-center gap-2">
                            <span class="text-blue-300">✓</span>
                            Business visibility
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-blue-300">✓</span>
                            Order management
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-blue-300">✓</span>
                            Delivery support
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Main Content -->
        <main class="mx-auto max-w-7xl px-4 py-9 sm:px-6 lg:px-8 lg:py-12">

            <div class="grid items-start gap-8 lg:grid-cols-[300px_minmax(0,1fr)]">

                <!-- Left Information Panel -->
                <aside class="space-y-5">

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                        <p class="text-xs font-extrabold uppercase tracking-widest text-blue-600">
                            Registration process
                        </p>

                        <h3 class="mt-2 text-xl font-black text-[#102b55]">
                            Your journey starts here
                        </h3>

                        <div class="mt-7 space-y-6">

                            <div class="flex gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-sm font-black text-white">
                                    01
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-800">Business information</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">
                                        Tell us about your business.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-sm font-black text-slate-500">
                                    02
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-700">Contact information</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">
                                        Provide your business contacts.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-sm font-black text-slate-500">
                                    03
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-700">Business location</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">
                                        Identify your business location.
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-sm font-black text-slate-500">
                                    04
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-slate-700">Verification</p>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">
                                        Submit and await review.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#102b55] p-6 text-white shadow-lg shadow-blue-900/10">
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-xl">
                            ?
                        </div>

                        <h3 class="font-extrabold">Need assistance?</h3>

                        <p class="mt-2 text-xs leading-6 text-blue-100/75">
                            Our support team can help you with your vendor registration and verification process.
                        </p>

                        <p class="mt-5 text-sm font-bold text-blue-300">
                            PAYONDELIVERY Support
                        </p>
                    </div>

                </aside>

                <!-- Registration Form -->
                <div class="min-w-0">

                    <!-- Existing Application -->
                    <div
                        v-if="vendorProfile"
                        class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 p-5"
                    >
                        <p class="text-sm font-extrabold text-blue-900">
                            Existing vendor application
                        </p>

                        <p class="mt-2 text-sm text-blue-800">
                            Application status:
                            <strong class="capitalize">
                                {{ vendorProfile.verification_status }}
                            </strong>
                        </p>

                        <p
                            v-if="vendorProfile.rejection_reason"
                            class="mt-2 text-sm text-red-700"
                        >
                            Reason: {{ vendorProfile.rejection_reason }}
                        </p>
                    </div>

                    <!-- Success -->
                    <div
                        v-if="submitted"
                        class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5"
                    >
                        <p class="font-extrabold text-emerald-800">
                            Application submitted successfully!
                        </p>
                        <p class="mt-1 text-sm text-emerald-700">
                            Your application is now awaiting administrator verification.
                        </p>
                    </div>

                    <form @submit.prevent="submitApplication" class="space-y-6">

                        <!-- Business Information -->
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            <div class="border-b border-slate-100 px-6 py-6 sm:px-8">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg font-black text-blue-700">
                                        01
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-black text-[#102b55]">
                                            Business Information
                                        </h3>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Tell us about your business identity.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">

                                <div class="sm:col-span-2">
                                    <label class="form-label">Registered Business Name *</label>
                                    <input
                                        v-model="form.business_name"
                                        type="text"
                                        placeholder="Enter your business name"
                                        class="form-input"
                                    />
                                    <p v-if="form.errors.business_name" class="form-error">
                                        {{ form.errors.business_name }}
                                    </p>
                                </div>

                                <div>
                                    <label class="form-label">Business Type</label>
                                    <select v-model="form.business_type" class="form-input">
                                        <option value="">Select business type</option>
                                        <option
                                            v-for="type in businessTypes"
                                            :key="type.value"
                                            :value="type.value"
                                        >
                                            {{ type.label }}
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label class="form-label">CAC Registration Number</label>
                                    <input
                                        v-model="form.business_registration_number"
                                        type="text"
                                        placeholder="Enter CAC number"
                                        class="form-input"
                                    />
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="form-label">Tax Identification Number</label>
                                    <input
                                        v-model="form.tax_identification_number"
                                        type="text"
                                        placeholder="Enter TIN if available"
                                        class="form-input"
                                    />
                                </div>

                            </div>
                        </section>

                        <!-- Contact -->
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            <div class="border-b border-slate-100 px-6 py-6 sm:px-8">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg font-black text-blue-700">
                                        02
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-black text-[#102b55]">
                                            Contact Information
                                        </h3>
                                        <p class="mt-1 text-xs text-slate-500">
                                            How can we reach your business?
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">

                                <div>
                                    <label class="form-label">Business Phone *</label>
                                    <input
                                        v-model="form.business_phone"
                                        type="tel"
                                        placeholder="080XXXXXXXX"
                                        class="form-input"
                                    />
                                    <p v-if="form.errors.business_phone" class="form-error">
                                        {{ form.errors.business_phone }}
                                    </p>
                                </div>

                                <div>
                                    <label class="form-label">Alternative Phone</label>
                                    <input
                                        v-model="form.alternative_phone"
                                        type="tel"
                                        placeholder="Alternative number"
                                        class="form-input"
                                    />
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="form-label">Business Email</label>
                                    <input
                                        v-model="form.business_email"
                                        type="email"
                                        placeholder="business@example.com"
                                        class="form-input"
                                    />
                                    <p v-if="form.errors.business_email" class="form-error">
                                        {{ form.errors.business_email }}
                                    </p>
                                </div>

                            </div>
                        </section>

                        <!-- Location -->
                        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                            <div class="border-b border-slate-100 px-6 py-6 sm:px-8">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg font-black text-blue-700">
                                        03
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-black text-[#102b55]">
                                            Business Location
                                        </h3>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Where does your business operate?
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">

                                <div>
                                    <label class="form-label">Country *</label>
                                    <input v-model="form.country" type="text" class="form-input" />
                                </div>

                                <div>
                                    <label class="form-label">State *</label>
                                    <input
                                        v-model="form.state"
                                        type="text"
                                        placeholder="e.g. Akwa Ibom"
                                        class="form-input"
                                    />
                                    <p v-if="form.errors.state" class="form-error">
                                        {{ form.errors.state }}
                                    </p>
                                </div>

                                <div>
                                    <label class="form-label">Local Government Area</label>
                                    <input
                                        v-model="form.lga"
                                        type="text"
                                        placeholder="Enter LGA"
                                        class="form-input"
                                    />
                                </div>

                                <div>
                                    <label class="form-label">City / Town *</label>
                                    <input
                                        v-model="form.city"
                                        type="text"
                                        placeholder="Enter city or town"
                                        class="form-input"
                                    />
                                    <p v-if="form.errors.city" class="form-error">
                                        {{ form.errors.city }}
                                    </p>
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="form-label">Full Business Address *</label>
                                    <textarea
                                        v-model="form.address"
                                        rows="4"
                                        placeholder="Enter your complete business address"
                                        class="form-input resize-y"
                                    ></textarea>
                                    <p v-if="form.errors.address" class="form-error">
                                        {{ form.errors.address }}
                                    </p>
                                </div>

                                <div>
                                    <label class="form-label">Postal Code</label>
                                    <input
                                        v-model="form.postal_code"
                                        type="text"
                                        placeholder="Postal code"
                                        class="form-input"
                                    />
                                </div>

                            </div>
                        </section>

                        
<!-- Business Verification Documents -->
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-100 px-6 py-6 sm:px-8">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-lg font-black text-blue-700">
                04
            </div>

            <div>
                <h3 class="text-lg font-black text-[#102b55]">
                    Business Verification Documents
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Upload documents required to verify your business.
                </p>
            </div>
        </div>
    </div>

    <div class="space-y-5 p-6 sm:p-8">

        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <p class="text-sm font-semibold text-blue-900">
                Accepted formats: PDF, JPG, JPEG and PNG.
            </p>
            <p class="mt-1 text-xs text-blue-700">
                Maximum file size: 5MB per document.
            </p>
        </div>

        <form @submit.prevent="uploadDocument" class="space-y-4">

            <div>
                <label class="form-label">Document Type</label>

                <select
                    v-model="documentForm.document_type"
                    class="form-input"
                    required
                >
                    <option value="">Select document type</option>
                    <option
                        v-for="type in documentTypes"
                        :key="type.value"
                        :value="type.value"
                    >
                        {{ type.label }}
                    </option>
                </select>

                <p v-if="documentForm.errors.document_type" class="form-error">
                    {{ documentForm.errors.document_type }}
                </p>
            </div>

            <div>
                <label class="form-label">Choose Document</label>

                <input
                    type="file"
                    accept=".pdf,.jpg,.jpeg,.png"
                    class="form-input"
                    @input="documentForm.document = $event.target.files[0]"
                    required
                />

                <p v-if="documentForm.errors.document" class="form-error">
                    {{ documentForm.errors.document }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="documentForm.processing"
                class="rounded-xl bg-[#1456c0] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#1048a3] disabled:opacity-60"
            >
                {{ documentForm.processing ? 'Uploading...' : 'Upload Document' }}
            </button>

        </form>

        <div class="border-t border-slate-100 pt-5">
            <h4 class="mb-4 text-sm font-extrabold text-[#102b55]">
                Uploaded Documents
            </h4>

            <div
                v-if="vendorDocuments.length === 0"
                class="rounded-xl border border-dashed border-slate-300 p-6 text-center"
            >
                <p class="text-sm text-slate-500">
                    No documents uploaded yet.
                </p>
            </div>

            <div
                v-for="document in vendorDocuments"
                :key="document.id"
                class="mb-3 flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="min-w-0">
                    <p class="break-words text-sm font-bold text-slate-800">
                        {{ document.document_name }}
                    </p>

                    <p class="mt-1 break-all text-xs text-slate-500">
                        {{ document.original_filename }}
                    </p>

                    <span class="mt-2 inline-block rounded-full bg-amber-50 px-3 py-1 text-xs font-bold capitalize text-amber-700">
                        {{ document.verification_status }}
                    </span>
                </div>

                <button
                    v-if="document.verification_status === 'pending'"
                    type="button"
                    @click="deleteDocument(document.id)"
                    class="self-start rounded-lg border border-red-200 px-4 py-2 text-xs font-bold text-red-600 hover:bg-red-50 sm:self-center"
                >
                    Remove
                </button>
            </div>
        </div>

    </div>
</section>


                        <!-- Declaration -->
                        <section class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
                            <h3 class="text-sm font-extrabold text-amber-900">
                                Application declaration
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-amber-800">
                                I confirm that the information supplied is accurate
                                and understand that my vendor account is subject
                                to PAYONDELIVERY verification and approval.
                            </p>
                        </section>

                        <!-- Submit -->
                        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">

                            <div>
                                <p class="text-sm font-extrabold text-[#102b55]">
                                    Ready to submit?
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Review your details before continuing.
                                </p>
                            </div>

                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#1456c0] px-8 py-3 text-sm font-extrabold text-white shadow-lg shadow-blue-700/20 transition hover:-translate-y-0.5 hover:bg-[#1048a3] disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {{ form.processing ? 'Submitting...' : 'Submit Application →' }}
                            </button>

                        </div>

                    </form>
                </div>

            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-6 text-center sm:flex-row sm:items-center sm:justify-between sm:text-left lg:px-8">
                <p class="text-xs font-semibold text-slate-500">
                    © {{ new Date().getFullYear() }} PAYONDELIVERY. All rights reserved.
                </p>

                <p class="text-xs text-slate-400">
                    Vendor Partner Registration Portal
                </p>
            </div>
        </footer>

    </div>
</template>

<style scoped>
.form-label {
    display: block;
    margin-bottom: 9px;
    color: #334155;
    font-size: 13px;
    font-weight: 800;
}

.form-input {
    width: 100%;
    min-height: 46px;
    border: 1px solid #dbe2ec;
    border-radius: 10px;
    background: #fff;
    padding: 11px 14px;
    color: #1e293b;
    font-size: 13px;
    font-weight: 500;
    outline: none;
    transition: border-color 150ms ease, box-shadow 150ms ease;
}

.form-input::placeholder {
    color: #94a3b8;
}

.form-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
}

.form-error {
    margin-top: 6px;
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
}
</style>
