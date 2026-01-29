<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AdminOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class AdminOrderController extends Controller
{
    public function __construct(
        protected AdminOrderService $orderService
    ) {}

    /**
     * Display a listing of orders (data from AdminOrderService).
     */
    public function index(Request $request): Response|RedirectResponse
    {
        try {
            $orders = $this->orderService->getOrdersList($request);
            $filters = $request->only(['search', 'order_status', 'payment_status', 'payment_method']);
            return Inertia::render('admin/Orders/Index', [
                'orders' => $orders,
                'filters' => $filters,
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin orders list failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->route('admin.dashboard')->withErrors(['orders' => 'Failed to load orders.']);
        }
    }

    /**
     * Display the specified order (details, items, payments; data from AdminOrderService).
     */
    public function show(Order $order): Response|RedirectResponse
    {
        try {
            $orderData = $this->orderService->getOrderDetails($order);
            return Inertia::render('admin/Orders/Show', [
                'orderData' => $orderData,
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin order show failed: ' . $e->getMessage(), ['order_id' => $order->id]);
            return redirect()->route('admin.orders.index')->withErrors(['order' => 'Failed to load order details.']);
        }
    }
}
