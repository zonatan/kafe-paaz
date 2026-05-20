<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the menus.
     */
   public function index(Request $request)  // ← Tambahkan Request $request
{
    $query = Menu::with('category');
    
    // Filter by category
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }
    
    // Filter by availability
    if ($request->has('available') && $request->available !== '') {
        $query->where('is_available', $request->available);
    }
    
    // Search by name
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }
    
    // Urutkan berdasarkan terbaru dan paginate
    $menus = $query->latest()->paginate(10);
    
    $categories = Category::where('is_active', true)->get();
    
    return view('admin.menus.index', compact('menus', 'categories'));
}

    /**
     * Update the specified menu in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $menu->image;
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        $menu->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui');
    }

    /**
     * Remove the specified menu from storage.
     */
    public function destroy(Menu $menu)
    {
        // Hapus gambar jika ada
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        
        $menu->delete();
        
        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus');
    }

    /**
     * Update menu availability status.
     */
    public function updateAvailability(Request $request, Menu $menu)
    {
        $request->validate([
            'is_available' => 'required|boolean'
        ]);

        $menu->update([
            'is_available' => $request->is_available
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status ketersediaan menu berhasil diupdate'
        ]);
    }
}