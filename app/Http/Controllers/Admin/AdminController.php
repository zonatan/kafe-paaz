<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Table;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $readyOrders = Order::where('status', 'ready')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalMenus = Menu::count();
        $totalTables = Table::count();
        
        $recentOrders = Order::with('table')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalOrders', 
            'pendingOrders', 
            'processingOrders',
            'readyOrders',
            'completedOrders',
            'totalRevenue', 
            'totalMenus',
            'totalTables',
            'recentOrders'
        ));
    }
}