<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $ordersQuery = Order::query()
            ->with([
                'customer:id,name,email',
                'vendorOrders.vendor:id,name,email',
                'vendorOrders.items',
            ]);

        // Search by order number, customer name, or email.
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

        // Filter by order fulfilment status.
        if ($request->filled('status')) {
            $ordersQuery->where('order_status', $request->input('status'));
        }

        // Filter by payment status.
        if ($request->filled('payment_status')) {
            $ordersQuery->where('payment_status', $request->input('payment_status'));
        }

        // Filter by date.
        if ($request->filled('date')) {
            $ordersQuery->whereDate('created_at', $request->input('date'));
        }

        $orders = $ordersQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Dashboard statistics.
        $statistics = [
            'total_orders' => Order::count(),

            'pending_orders' => Order::where('order_status', 'pending')->count(),

            'processing_orders' => Order::whereIn('order_status', [
                'accepted',
                'processing',
            ])->count(),

            'delivered_orders' => Order::whereIn('order_status', [
                'delivered',
                'completed',
            ])->count(),

            'cancelled_orders' => Order::where('order_status', 'cancelled')->count(),

            'paid_revenue' => Order::where('payment_status', 'paid')
                ->sum('total_amount'),

            'unpaid_orders' => Order::whereIn('payment_status', [
                'pending',
                'unpaid',
            ])->count(),
        ];

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'statistics' => $statistics,

            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
                'payment_status' => $request->input('payment_status', ''),
                'date' => $request->input('date', ''),
            ],
        ]);
    }
}
