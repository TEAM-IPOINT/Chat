<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\VendorOrder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $tabs = [
            'all' => 'All Orders',
            'new' => 'New Orders',
            'pending_confirmation' => 'Pending Confirmation',
            'confirmed' => 'Confirmed Orders',
            'processing' => 'Processing',
            'ready_for_pickup' => 'Ready for Pickup',
            'in_transit' => 'In Transit',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'returned' => 'Returned',
            'disputes' => 'Disputes',
        ];

        $activeTab = $request->input('tab', 'all');

        if (! array_key_exists($activeTab, $tabs)) {
            $activeTab = 'all';
        }

        $ordersQuery = Order::query()
            ->with([
                'customer:id,name,email',
                'vendorOrders.vendor:id,name,email',
                'vendorOrders.items',
            ]);

        // Apply selected order category.
        switch ($activeTab) {
            case 'new':
                $ordersQuery->where('order_status', 'pending');
                break;

            case 'pending_confirmation':
                $ordersQuery->whereHas('vendorOrders', function ($query) {
                    $query->where('status', 'awaiting_vendor_acceptance');
                });
                break;

            case 'confirmed':
                $ordersQuery->whereHas('vendorOrders', function ($query) {
                    $query->whereNotNull('accepted_at');
                });
                break;

            case 'processing':
                $ordersQuery->whereHas('vendorOrders', function ($query) {
                    $query->whereNotNull('processing_started_at');
                });
                break;

            case 'ready_for_pickup':
                $ordersQuery->whereHas('vendorOrders', function ($query) {
                    $query->whereNotNull('ready_for_pickup_at');
                });
                break;

            case 'in_transit':
                $ordersQuery->whereHas('vendorOrders.deliveries', function ($query) {
                    $query->whereIn('status', [
                        'in_transit',
                        'out_for_delivery',
                    ]);
                });
                break;

            case 'delivered':
                $ordersQuery->whereHas('vendorOrders.deliveries', function ($query) {
                    $query->where('status', 'delivered');
                });
                break;

            case 'cancelled':
                $ordersQuery->where('order_status', 'cancelled');
                break;

            case 'returned':
                $ordersQuery->whereHas('vendorOrders.deliveries', function ($query) {
                    $query->where('status', 'returned');
                });
                break;

            case 'disputes':
                // Disputes module has not yet been implemented.
                $ordersQuery->whereRaw('1 = 0');
                break;
        }

        // Search by order reference, customer name or email.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $ordersQuery->where(function ($query) use ($search) {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Additional overall order status filter.
        if ($request->filled('status')) {
            $ordersQuery->where(
                'order_status',
                $request->input('status')
            );
        }

        // Payment status filter.
        if ($request->filled('payment_status')) {
            $ordersQuery->where(
                'payment_status',
                $request->input('payment_status')
            );
        }

        // Date filter.
        if ($request->filled('date')) {
            $ordersQuery->whereDate(
                'created_at',
                $request->input('date')
            );
        }

        $orders = $ordersQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Count unique customer orders for each tab.
        $tabCounts = [
            'all' => Order::count(),

            'new' => Order::where('order_status', 'pending')->count(),

            'pending_confirmation' => Order::whereHas(
                'vendorOrders',
                fn ($query) => $query->where(
                    'status',
                    'awaiting_vendor_acceptance'
                )
            )->count(),

            'confirmed' => Order::whereHas(
                'vendorOrders',
                fn ($query) => $query->whereNotNull('accepted_at')
            )->count(),

            'processing' => Order::whereHas(
                'vendorOrders',
                fn ($query) => $query->whereNotNull('processing_started_at')
            )->count(),

            'ready_for_pickup' => Order::whereHas(
                'vendorOrders',
                fn ($query) => $query->whereNotNull('ready_for_pickup_at')
            )->count(),

            'in_transit' => Order::whereHas(
                'vendorOrders.deliveries',
                fn ($query) => $query->whereIn('status', [
                    'in_transit',
                    'out_for_delivery',
                ])
            )->count(),

            'delivered' => Order::whereHas(
                'vendorOrders.deliveries',
                fn ($query) => $query->where('status', 'delivered')
            )->count(),

            'cancelled' => Order::where(
                'order_status',
                'cancelled'
            )->count(),

            'returned' => Order::whereHas(
                'vendorOrders.deliveries',
                fn ($query) => $query->where('status', 'returned')
            )->count(),

            'disputes' => 0,
        ];

        $statistics = [
            'total_orders' => Order::count(),

            'pending_orders' => Order::where(
                'order_status',
                'pending'
            )->count(),

            'processing_orders' => Order::whereHas(
                'vendorOrders',
                fn ($query) => $query->whereNotNull('processing_started_at')
            )->count(),

            'delivered_orders' => Order::whereHas(
                'vendorOrders.deliveries',
                fn ($query) => $query->where('status', 'delivered')
            )->count(),

            'cancelled_orders' => Order::where(
                'order_status',
                'cancelled'
            )->count(),

            'paid_revenue' => Order::where(
                'payment_status',
                'paid'
            )->sum('total_amount'),

            'unpaid_orders' => Order::whereIn('payment_status', [
                'pending',
                'unpaid',
            ])->count(),
        ];

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'statistics' => $statistics,
            'tabs' => $tabs,
            'tabCounts' => $tabCounts,
            'activeTab' => $activeTab,

            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
                'payment_status' => $request->input('payment_status', ''),
                'date' => $request->input('date', ''),
            ],
        ]);
    }
}
