<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Order;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function showMenu($table_number)
    {
        $table = Table::where('number', $table_number)->firstOrFail();
        
        // Check if table has active order
        $activeOrder = $table->activeOrder;
        
        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true);
        }])->where('is_active', true)->get();

        $cart = Session::get("cart_table_{$table->id}", []);

        return view('customer.menu', compact('table', 'categories', 'cart', 'activeOrder'));
    }

    public function addToCart(Request $request, $table_number)
    {
        $table = Table::where('number', $table_number)->firstOrFail();
        $menu = Menu::findOrFail($request->menu_id);
        
        $cart = Session::get("cart_table_{$table->id}", []);
        
        $itemKey = $menu->id . '_' . ($request->notes ?? 'no_notes');
        
        if (isset($cart[$itemKey])) {
            $cart[$itemKey]['quantity'] += $request->quantity;
        } else {
            $cart[$itemKey] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $request->quantity,
                'notes' => $request->notes,
                'image' => $menu->image
            ];
        }
        
        Session::put("cart_table_{$table->id}", $cart);
        
        return response()->json([
            'success' => true,
            'cart_count' => array_sum(array_column($cart, 'quantity')),
            'message' => 'Item berhasil ditambahkan ke keranjang'
        ]);
    }

    public function getCart($table_number)
    {
        $table = Table::where('number', $table_number)->firstOrFail();
        $cart = Session::get("cart_table_{$table->id}", []);
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return response()->json([
            'cart' => $cart,
            'total' => $total,
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }

    public function updateCart(Request $request, $table_number)
    {
        $table = Table::where('number', $table_number)->firstOrFail();
        $cart = Session::get("cart_table_{$table->id}", []);
        
        $itemKey = $request->item_key;
        
        if (isset($cart[$itemKey])) {
            if ($request->quantity <= 0) {
                unset($cart[$itemKey]);
            } else {
                $cart[$itemKey]['quantity'] = $request->quantity;
            }
            
            Session::put("cart_table_{$table->id}", $cart);
        }
        
        return response()->json(['success' => true]);
    }

    public function removeFromCart(Request $request, $table_number)
    {
        $table = Table::where('number', $table_number)->firstOrFail();
        $cart = Session::get("cart_table_{$table->id}", []);
        
        $itemKey = $request->item_key;
        
        if (isset($cart[$itemKey])) {
            unset($cart[$itemKey]);
            Session::put("cart_table_{$table->id}", $cart);
        }
        
        return response()->json(['success' => true]);
    }

    public function checkout(Request $request, $table_number)
{
    $table = Table::where('number', $table_number)->firstOrFail();
    $cart = Session::get("cart_table_{$table->id}", []);
    
    if (empty($cart)) {
        return response()->json([
            'success' => false, 
            'message' => 'Keranjang kosong. Silakan tambahkan item terlebih dahulu.'
        ]);
    }

    // Validate request
    $request->validate([
        'customer_name' => 'nullable|string|max:100',
        'notes' => 'nullable|string|max:500'
    ]);

    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    try {
        $order = Order::create([
            'table_id' => $table->id,
            'customer_name' => $request->customer_name,
            'total_amount' => $total,
            'notes' => $request->notes,
            'status' => 'pending',
            'payment_method' => 'cash',
            'payment_status' => 'pending'
        ]);

        foreach ($cart as $item) {
            $order->items()->create([
                'menu_id' => $item['menu_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'notes' => $item['notes']
            ]);
        }

        Session::forget("cart_table_{$table->id}");

        return response()->json([
            'success' => true,
            'order_number' => $order->order_number,
            'message' => 'Pesanan berhasil dibuat! Silakan tunjukkan kode pesanan ke kasir.'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage()
        ]);
    }
}

    public function orderStatus($table_number, $order_number)
    {
        $table = Table::where('number', $table_number)->firstOrFail();
        $order = Order::with('items.menu')
            ->where('order_number', $order_number)
            ->where('table_id', $table->id)
            ->firstOrFail();

        return view('customer.order-status', compact('table', 'order'));
    }

    public function getOrderStatus($table_number, $order_number)
    {
        $table = Table::where('number', $table_number)->firstOrFail();
        $order = Order::where('order_number', $order_number)
            ->where('table_id', $table->id)
            ->firstOrFail();

        return response()->json([
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'total_amount' => $order->total_amount
        ]);
    }
}