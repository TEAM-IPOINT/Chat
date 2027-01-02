
<script setup>
import { computed, reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import {
    Search,
    FileText,
    Eye,
    CheckCircle,
    XCircle,
    Clock,
    ShieldCheck,
} from 'lucide-vue-next';

import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    documents: {
        type: Object,
        required: true,
    },
    statistics: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const form = reactive({
    search: props.filters.search || '',
    status: props.filters.status || '',
});

const searchDocuments = () => {
    router.get('/admin/vendor-documents', form, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const statusClass = (status) => {
    return {
        pending: 'bg-amber-100 text-amber-800',
        approved: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800',
    }[status] || 'bg-slate-100 text-slate-700';
};

const viewDocument = (document) => {
    window.open(
        `/admin/vendor-documents/${document.id}/view`,
        '_blank',
        'noopener,noreferrer'
    );
};

const approveDocument = (document) => {
    if (!confirm('Approve this document?')) return;

    router.post(
        `/admin/vendor-documents/${document.id}/approve`,
        {},
        { preserveScroll: true }
    );
};

const rejectDocument = (document) => {
    const reason = window.prompt(
        'Enter the reason for rejecting this document:'
    );

    if (!reason || reason.trim().length < 10) {
        alert('Please enter a rejection reason of at least 10 characters.');
        return;
    }

    router.post(
        `/admin/vendor-documents/${document.id}/reject`,
        { review_notes: reason },
        { preserveScroll: true }
    );
};
</script>

<template>
    <Head title="Vendor Documents" />

    <div class="space-y-6">

        <!-- Header -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Vendor Documents
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Review, verify and manage documents submitted by vendors.
            </p>
        </div>

        <!-- Statistics -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Total Documents</p>
                    <FileText class="h-5 w-5 text-blue-600" />
                </div>

                <p class="mt-3 text-3xl font-bold text-slate-900">
                    {{ statistics.total }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Pending Review</p>
                    <Clock class="h-5 w-5 text-amber-600" />
                </div>

                <p class="mt-3 text-3xl font-bold text-amber-600">
                    {{ statistics.pending }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Approved</p>
                    <CheckCircle class="h-5 w-5 text-green-600" />
                </div>

                <p class="mt-3 text-3xl font-bold text-green-600">
                    {{ statistics.approved }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">Rejected</p>
                    <XCircle class="h-5 w-5 text-red-600" />
                </div>

                <p class="mt-3 text-3xl font-bold text-red-600">
                    {{ statistics.rejected }}
                </p>
            </div>

        </div>

        <!-- Search and Filter -->
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row">

                <div class="relative flex-1">
                    <Search class="absolute left-3 top-3 h-4 w-4 text-slate-400" />

                    <input
                        v-model="form.search"
                        @keyup.enter="searchDocuments"
                        type="text"
                        placeholder="Search vendor or document name..."
                        class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-4 text-sm focus:border-blue-500 focus:outline-none"
                    />
                </div>

                <select
                    v-model="form.status"
                    @change="searchDocuments"
                    class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none"
                >
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>

                <button
                    type="button"
                    @click="searchDocuments"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                >
                    Search
                </button>

            </div>
        </div>

        <!-- Documents Table -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-bold text-slate-900">
                    Submitted Documents
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    {{ documents.total }} document(s) found.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Document</th>
                            <th class="px-5 py-4">Vendor</th>
                            <th class="px-5 py-4">Document Type</th>
                            <th class="px-5 py-4">Submitted</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        <tr
                            v-for="document in documents.data"
                            :key="document.id"
                            class="hover:bg-slate-50"
                        >
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="rounded-lg bg-blue-50 p-2">
                                        <FileText class="h-5 w-5 text-blue-600" />
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ document.document_name || document.original_filename }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ document.original_filename }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ document.vendor_profile?.business_name || 'Unknown Vendor' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ document.vendor_profile?.user?.email || '' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ document.document_type }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ document.created_at
                                    ? new Date(document.created_at).toLocaleDateString('en-NG')
                                    : 'N/A'
                                }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-semibold capitalize"
                                    :class="statusClass(document.verification_status)"
                                >
                                    {{ document.verification_status }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">

                                    <button
                                        type="button"
                                        @click="viewDocument(document)"
                                        title="View document"
                                        class="rounded-lg border border-slate-200 p-2 text-blue-600 hover:bg-blue-50"
                                    >
                                        <Eye class="h-4 w-4" />
                                    </button>

                                    <button
                                        v-if="document.verification_status === 'pending'"
                                        type="button"
                                        @click="approveDocument(document)"
                                        title="Approve document"
                                        class="rounded-lg border border-green-200 p-2 text-green-600 hover:bg-green-50"
                                    >
                                        <CheckCircle class="h-4 w-4" />
                                    </button>

                                    <button
                                        v-if="document.verification_status === 'pending'"
                                        type="button"
                                        @click="rejectDocument(document)"
                                        title="Reject document"
                                        class="rounded-lg border border-red-200 p-2 text-red-600 hover:bg-red-50"
                                    >
                                        <XCircle class="h-4 w-4" />
                                    </button>

                                </div>
                            </td>
                        </tr>

                        <tr v-if="documents.data.length === 0">
                            <td colspan="6" class="px-5 py-12 text-center">
                                <FileText class="mx-auto h-9 w-9 text-slate-300" />

                                <p class="mt-3 font-semibold text-slate-700">
                                    No vendor documents found
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Documents submitted by vendors will appear here.
                                </p>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                v-if="documents.links?.length > 3"
                class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-4"
            >
                <p class="text-xs text-slate-500">
                    Showing {{ documents.from || 0 }} to
                    {{ documents.to || 0 }} of {{ documents.total }} documents
                </p>

                <div class="flex flex-wrap gap-1">
                    <button
                        v-for="link in documents.links"
                        :key="link.label"
                        type="button"
                        :disabled="!link.url"
                        @click="link.url && router.visit(link.url, {
                            preserveScroll: true,
                        })"
                        class="rounded-lg px-3 py-2 text-xs"
                        :class="link.active
                            ? 'bg-blue-600 text-white'
                            : 'border border-slate-200 text-slate-600 hover:bg-slate-50'"
                        v-html="link.label"
                    />
                </div>
            </div>

        </div>

    </div>
</template>
