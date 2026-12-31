<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DeliveryController extends Controller
{
    public function index(Request $request): Response
    {
        $tabs = [
            'all' => 'All Deliveries',
            'unassigned' => 'Unassigned',
            'assigned' => 'Assigned',
            'accepted' => 'Accepted',
            'picked_up' => 'Picked Up',
            'in_transit' => 'In Transit',
            'out_for_delivery' => 'Out for Delivery',
            'delivered' => 'Delivered',
            'failed' => 'Failed',
            'returned' => 'Returned',
            'cancelled' => 'Cancelled',
        ];

        $activeTab = $request->input('tab', 'all');

        if (! array_key_exists($activeTab, $tabs)) {
            $activeTab = 'all';
        }

        $deliveriesQuery = Delivery::query()
            ->with([
                'order:id,order_number,customer_id',
                'order.customer:id,name,email',
                'vendorOrder:id,order_id,vendor_id,vendor_order_number',
                'vendorOrder.vendor:id,name,email',
                'deliveryAgent:id,name,email',
            ]);

        // Filter by selected navigation tab.
        if ($activeTab !== 'all') {
            $deliveriesQuery->where('status', $activeTab);
        }

        // Search deliveries, orders, recipients and agents.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $deliveriesQuery->where(function ($query) use ($search) {
                $query->where('delivery_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_phone', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where(
                            'order_number',
                            'like',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('deliveryAgent', function ($agentQuery) use ($search) {
                        $agentQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Additional delivery status filter.
        if ($request->filled('status')) {
            $deliveriesQuery->where(
                'status',
                $request->input('status')
            );
        }

        // Delivery method filter.
        if ($request->filled('delivery_method')) {
            $deliveriesQuery->where(
                'delivery_method',
                $request->input('delivery_method')
            );
        }

        // Delivery agent filter.
        if ($request->filled('delivery_agent_id')) {
            $deliveriesQuery->where(
                'delivery_agent_id',
                $request->input('delivery_agent_id')
            );
        }

        // Date filter.
        if ($request->filled('date')) {
            $deliveriesQuery->whereDate(
                'created_at',
                $request->input('date')
            );
        }

        $deliveries = $deliveriesQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Navigation counts.
        $tabCounts = [
            'all' => Delivery::count(),

            'unassigned' => Delivery::where('status', 'unassigned')->count(),

            'assigned' => Delivery::where('status', 'assigned')->count(),

            'accepted' => Delivery::where('status', 'accepted')->count(),

            'picked_up' => Delivery::where('status', 'picked_up')->count(),

            'in_transit' => Delivery::where('status', 'in_transit')->count(),

            'out_for_delivery' => Delivery::where(
                'status',
                'out_for_delivery'
            )->count(),

            'delivered' => Delivery::where('status', 'delivered')->count(),

            'failed' => Delivery::where('status', 'failed')->count(),

            'returned' => Delivery::where('status', 'returned')->count(),

            'cancelled' => Delivery::where('status', 'cancelled')->count(),
        ];

        // Operational statistics.
        $statistics = [
            'total_deliveries' => Delivery::count(),

            'unassigned_deliveries' => Delivery::whereNull('delivery_agent_id')
                ->whereNotIn('status', [
                    'delivered',
                    'cancelled',
                    'returned',
                ])->count(),

            'assigned_deliveries' => Delivery::whereNotNull('delivery_agent_id')
                ->whereIn('status', ['assigned', 'accepted'])
                ->count(),

            'active_deliveries' => Delivery::whereIn('status', [
                'picked_up',
                'in_transit',
                'out_for_delivery',
            ])->count(),

            'delivered_deliveries' => Delivery::where(
                'status',
                'delivered'
            )->count(),

            'failed_deliveries' => Delivery::where(
                'status',
                'failed'
            )->count(),

            'returned_deliveries' => Delivery::where(
                'status',
                'returned'
            )->count(),

            'total_delivery_revenue' => Delivery::where(
                'status',
                'delivered'
            )->sum('total_fee'),
        ];

        return Inertia::render('Admin/Deliveries/Index', [
            'deliveries' => $deliveries,
            'statistics' => $statistics,
            'tabs' => $tabs,
            'tabCounts' => $tabCounts,
            'activeTab' => $activeTab,

            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
                'delivery_method' => $request->input('delivery_method', ''),
                'delivery_agent_id' => $request->input('delivery_agent_id', ''),
                'date' => $request->input('date', ''),
            ],
        ]);
    }
}
