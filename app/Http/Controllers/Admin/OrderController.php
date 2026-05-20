<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'items.menu'])
            ->latest()
            ->paginate(10);

        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'ready' => Order::where('status', 'ready')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['table', 'items.menu']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,processing,ready,completed,cancelled'
    ]);

    $order->update(['status' => $request->status]);

    // Untuk AJAX/JSON request
    if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diperbarui',
            'status' => $order->status
        ]);
    }

    return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui');
}


    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid'
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui');
    }

public function kitchenDisplay()
{
    $orders = Order::with(['table', 'items.menu'])
        ->whereIn('status', ['confirmed', 'processing'])
        ->orderBy('created_at', 'asc')
        ->get();

    // Untuk AJAX refresh, kita tetap return view yang sama
    // Tapi nanti di JavaScript kita akan mengambil data via endpoint terpisah
    return view('admin.kitchen-display', compact('orders'));
}

// Method baru untuk mendapatkan data JSON (untuk notifikasi)
public function getKitchenData()
{
    $orders = Order::with(['table', 'items.menu'])
        ->whereIn('status', ['confirmed', 'processing'])
        ->orderBy('created_at', 'asc')
        ->get();
    
    $confirmed = $orders->where('status', 'confirmed')->count();
    $processing = $orders->where('status', 'processing')->count();
    
    return response()->json([
        'orders' => $orders,
        'confirmed_count' => $confirmed,
        'processing_count' => $processing,
        'total_active' => $orders->count(),
        'last_update' => now()->toIso8601String()
    ]);
}

public function checkNewOrders(Request $request)
{
    $lastCheck = $request->get('last_check', now()->subMinutes(5));
    
    // Coba parse last_check
    try {
        $lastCheckDate = new \DateTime($lastCheck);
    } catch (\Exception $e) {
        $lastCheckDate = now()->subMinutes(5);
    }
    
    $newOrders = Order::with(['table', 'items.menu'])
        ->whereIn('status', ['confirmed', 'processing'])
        ->where('created_at', '>', $lastCheckDate)
        ->orderBy('created_at', 'desc')
        ->get();
    
    $count = $newOrders->count();
    
    // Format data untuk notifikasi
    $notifications = [];
    foreach ($newOrders as $order) {
        $notifications[] = [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'table_number' => $order->table->number ?? '?',
            'items_count' => $order->items->count(),
            'created_at' => $order->created_at->diffForHumans()
        ];
    }
    
    return response()->json([
        'has_new' => $count > 0,
        'count' => $count,
        'notifications' => $notifications,
        'last_check' => now()->toIso8601String()
    ]);
}

}