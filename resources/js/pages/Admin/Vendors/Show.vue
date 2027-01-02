
<script setup>
import { computed, reactive } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Building2,
    UserRound,
    MapPin,
    Phone,
    Mail,
    FileText,
    CheckCircle,
    XCircle,
    Ban,
    Store,
    CalendarDays,
} from 'lucide-vue-next';

import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    vendor: {
        type: Object,
        required: true,
    },
});

const page = usePage();

const permissions = computed(
    () => page.props.auth?.user?.permissions ?? []
);

const can = (permission) => permissions.value.includes(permission);

const rejectionForm = reactive({
    rejection_reason: '',
});

const suspensionForm = reactive({
    suspension_reason: '',
});

const statusClass = computed(() => {
    const status = props.vendor.verification_status;

    return {
        pending: 'bg-amber-100 text-amber-800',
        approved: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800',
        suspended: 'bg-slate-200 text-slate-700',
    }[status] ?? 'bg-slate-100 text-slate-700';
});

const formatDate = (date) => {
    if (!date) return 'Not available';

    return new Date(date).toLocaleDateString('en-NG', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};

const approveVendor = () => {
    if (!confirm('Are you sure you want to approve this vendor?')) return;

    router.post(`/admin/vendors/${props.vendor.id}/approve`, {}, {
        preserveScroll: true,
    });
};

const rejectVendor = () => {
    if (!rejectionForm.rejection_reason.trim()) {
        alert('Please provide a reason for rejecting this vendor.');
        return;
    }

    if (!confirm('Are you sure you want to reject this vendor?')) return;

    router.post(
        `/admin/vendors/${props.vendor.id}/reject`,
        rejectionForm,
        {
            preserveScroll: true,
            onSuccess: () => {
                rejectionForm.rejection_reason = '';
            },
        }
    );
};

const suspendVendor = () => {
    if (!suspensionForm.suspension_reason.trim()) {
        alert('Please provide a reason for suspending this vendor.');
        return;
    }

    if (!confirm('Are you sure you want to suspend this vendor?')) return;

    router.post(
        `/admin/vendors/${props.vendor.id}/suspend`,
        suspensionForm,
        {
            preserveScroll: true,
            onSuccess: () => {
                suspensionForm.suspension_reason = '';
            },
        }
    );
};
</script>

<template>
    <Head :title="`Vendor Details - ${vendor.business_name}`" />

    <div class="space-y-6">

        <!-- Page Header -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <Link
                    href="/admin/vendors"
                    class="mb-3 inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600"
                >
                    <ArrowLeft class="h-4 w-4" />
                    Back to Vendors
                </Link>

                <h1 class="text-2xl font-bold text-slate-900">
                    Vendor Details
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Review vendor information and verification status.
                </p>
            </div>

            <span
                class="rounded-full px-4 py-2 text-xs font-bold uppercase"
                :class="statusClass"
            >
                {{ vendor.verification_status }}
            </span>
        </div>

        <!-- Business Information -->
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <Building2 class="h-5 w-5 text-blue-600" />

                <h2 class="font-bold text-slate-900">
                    Business Information
                </h2>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-xs text-slate-500">Business Name</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.business_name || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Business Type</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.business_type || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Registration Number</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.business_registration_number || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Tax Identification Number</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.tax_identification_number || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Business Email</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.business_email || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Business Phone</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.business_phone || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Alternative Phone</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.alternative_phone || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Country</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.country || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">State</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.state || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">LGA</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.lga || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">City</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.city || 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Postal Code</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.postal_code || 'Not provided' }}
                    </p>
                </div>

                <div class="md:col-span-2 lg:col-span-3">
                    <p class="text-xs text-slate-500">Business Address</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.address || 'Not provided' }}
                    </p>
                </div>

            </div>
        </section>

        <!-- Account Owner -->
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <UserRound class="h-5 w-5 text-blue-600" />

                <h2 class="font-bold text-slate-900">
                    Vendor Account Owner
                </h2>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div>
                    <p class="text-xs text-slate-500">Account Name</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.user?.name || 'Not available' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Account Email</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.user?.email || 'Not available' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Vendor ID</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        #{{ vendor.id }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Registration Information -->
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <CalendarDays class="h-5 w-5 text-blue-600" />

                <h2 class="font-bold text-slate-900">
                    Registration and Verification
                </h2>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div>
                    <p class="text-xs text-slate-500">Submitted Date</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ formatDate(vendor.submitted_at) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Last Verification Date</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ formatDate(vendor.verified_at) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Verified By</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.verifier?.name || 'Not yet verified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Active Status</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.is_active ? 'Active' : 'Inactive' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Number of Stores</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.stores?.length || 0 }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Number of Documents</p>
                    <p class="mt-1 font-semibold text-slate-900">
                        {{ vendor.documents?.length || 0 }}
                    </p>
                </div>
            </div>

            <div
                v-if="vendor.rejection_reason"
                class="mt-5 rounded-lg bg-red-50 p-4"
            >
                <p class="text-xs font-bold text-red-700">
                    Rejection Reason
                </p>
                <p class="mt-1 text-sm text-red-800">
                    {{ vendor.rejection_reason }}
                </p>
            </div>

            <div
                v-if="vendor.suspension_reason"
                class="mt-5 rounded-lg bg-amber-50 p-4"
            >
                <p class="text-xs font-bold text-amber-700">
                    Suspension Reason
                </p>
                <p class="mt-1 text-sm text-amber-800">
                    {{ vendor.suspension_reason }}
                </p>
            </div>
        </section>

        <!-- Vendor Documents -->
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <FileText class="h-5 w-5 text-blue-600" />

                <h2 class="font-bold text-slate-900">
                    Submitted Documents
                </h2>
            </div>

            <div
                v-if="vendor.documents?.length"
                class="space-y-3"
            >
                <div
                    v-for="document in vendor.documents"
                    :key="document.id"
                    class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-slate-200 p-4"
                >
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-blue-50 p-3">
                            <FileText class="h-5 w-5 text-blue-600" />
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-slate-900">
                                {{ document.document_name || document.original_filename }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ document.document_type }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ document.original_filename }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold"
                            :class="{
                                'bg-amber-100 text-amber-800': document.verification_status === 'pending',
                                'bg-green-100 text-green-800': document.verification_status === 'approved',
                                'bg-red-100 text-red-800': document.verification_status === 'rejected',
                            }"
                        >
                            {{ document.verification_status }}
                        </span>
                    </div>
                </div>
            </div>

            <div
                v-else
                class="rounded-lg bg-slate-50 p-8 text-center"
            >
                <FileText class="mx-auto h-8 w-8 text-slate-400" />
                <p class="mt-2 text-sm text-slate-500">
                    No documents have been submitted by this vendor.
                </p>
            </div>
        </section>

        <!-- Verification Actions -->
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 font-bold text-slate-900">
                Vendor Verification Actions
            </h2>

            <div
                v-if="vendor.verification_status === 'pending'"
                class="space-y-5"
            >
                <div
                    v-if="can('vendors.approve')"
                    class="rounded-lg border border-green-200 bg-green-50 p-4"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-green-800">
                                Approve Vendor
                            </p>
                            <p class="mt-1 text-xs text-green-700">
                                Approve this vendor's registration.
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="approveVendor"
                            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                        >
                            <CheckCircle class="h-4 w-4" />
                            Approve Vendor
                        </button>
                    </div>
                </div>

                <div
                    v-if="can('vendors.reject')"
                    class="rounded-lg border border-red-200 bg-red-50 p-4"
                >
                    <p class="font-semibold text-red-800">
                        Reject Vendor
                    </p>

                    <textarea
                        v-model="rejectionForm.rejection_reason"
                        rows="3"
                        placeholder="Enter the reason for rejecting this vendor..."
                        class="mt-3 w-full rounded-lg border border-red-200 bg-white p-3 text-sm focus:border-red-500 focus:outline-none"
                    ></textarea>

                    <button
                        type="button"
                        @click="rejectVendor"
                        class="mt-3 inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        <XCircle class="h-4 w-4" />
                        Reject Vendor
                    </button>
                </div>
            </div>

            <div
                v-if="vendor.verification_status === 'approved' && can('vendors.suspend')"
                class="rounded-lg border border-amber-200 bg-amber-50 p-4"
            >
                <p class="font-semibold text-amber-800">
                    Suspend Vendor
                </p>

                <textarea
                    v-model="suspensionForm.suspension_reason"
                    rows="3"
                    placeholder="Enter the reason for suspending this vendor..."
                    class="mt-3 w-full rounded-lg border border-amber-200 bg-white p-3 text-sm focus:border-amber-500 focus:outline-none"
                ></textarea>

                <button
                    type="button"
                    @click="suspendVendor"
                    class="mt-3 inline-flex items-center gap-2 rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700"
                >
                    <Ban class="h-4 w-4" />
                    Suspend Vendor
                </button>
            </div>

            <div
                v-if="
                    (vendor.verification_status === 'pending' &&
                    !can('vendors.approve') &&
                    !can('vendors.reject')) ||
                    (vendor.verification_status === 'approved' &&
                    !can('vendors.suspend')) ||
                    ['rejected', 'suspended'].includes(vendor.verification_status)
                "
                class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500"
            >
                No verification actions are currently available for your account and this vendor's status.
            </div>
        </section>

    </div>
</template>
