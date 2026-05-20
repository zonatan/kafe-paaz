<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TableController extends Controller
{
    /**
     * Display a listing of the tables.
     */
    public function index()
    {
        $tables = Table::all();
        return view('admin.tables.index', compact('tables'));
    }

    /**
     * Store a newly created table in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|unique:tables,number',
            'capacity' => 'required|integer|min:1|max:20',
        ]);

        Table::create([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil ditambahkan');
    }

    /**
     * Update the specified table in storage.
     */
    public function update(Request $request, Table $table)
    {
        $request->validate([
            'number' => 'required|unique:tables,number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:20',
        ]);

        $table->update([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil diperbarui');
    }

    /**
     * Remove the specified table from storage.
     */
    public function destroy(Table $table)
    {
        $table->delete();
        
        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus');
    }

    /**
     * Generate QR code for a table - GUNAKAN SVG
     */
    public function generateQRCode($table)
    {
        $table = Table::findOrFail($table);
        $url = route('customer.menu', ['table' => $table->number]);
        
        // GUNAKAN SVG format (bekerja dengan GD)
        $qrCode = QrCode::format('svg')
            ->size(300)
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->margin(1)
            ->generate($url);
            
        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Download QR code for a table - GUNAKAN PNG dengan GD
     */
    public function downloadQRCode($table)
    {
        $table = Table::findOrFail($table);
        $url = route('customer.menu', ['table' => $table->number]);
        
        // GUNAKAN PNG dengan encoding yang compatible
        $qrCode = QrCode::format('png')
            ->size(400)
            ->backgroundColor(255, 255, 255)
            ->color(0, 0, 0)
            ->margin(1)
            ->generate($url);
            
        $filename = "qr-code-meja-{$table->number}.png";
        
        return response($qrCode)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"")
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Display bulk QR code generation page.
     */
    public function bulkGenerate()
    {
        $tables = Table::all();
        return view('admin.tables.bulk-generate', compact('tables'));
    }
}