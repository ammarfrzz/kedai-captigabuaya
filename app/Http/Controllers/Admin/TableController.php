<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Tampilkan halaman Kelola Meja (50 meja).
     */
    public function index()
    {
        $tables = CafeTable::orderBy('table_number')->get(['id', 'table_number', 'status', 'updated_at']);
        $totalTables = $tables->count();
        $availableCount = $tables->where('status', CafeTable::STATUS_AVAILABLE)->count();
        $occupiedCount = $tables->where('status', CafeTable::STATUS_OCCUPIED)->count();

        return view('admin.tables.index', compact(
            'tables',
            'totalTables',
            'availableCount',
            'occupiedCount'
        ));
    }

    /**
     * Ambil status terbaru seluruh meja dalam format JSON.
     */
    public function status()
    {
        $tables = CafeTable::orderBy('table_number')->get(['id', 'table_number', 'status', 'updated_at']);

        return response()->json([
            'success' => true,
            'tables' => $tables,
            'total' => $tables->count(),
            'available_count' => $tables->where('status', CafeTable::STATUS_AVAILABLE)->count(),
            'occupied_count' => $tables->where('status', CafeTable::STATUS_OCCUPIED)->count(),
        ]);
    }

    /**
     * Toggle status satu meja (available <-> occupied).
     */
    public function toggle(Request $request, int $tableNumber)
    {
        $table = CafeTable::where('table_number', $tableNumber)->first();

        if (!$table) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => "Meja nomor {$tableNumber} tidak ditemukan.",
                ], 404);
            }

            return back()->with('error', "Meja nomor {$tableNumber} tidak ditemukan.");
        }

        $newStatus = $table->isAvailable()
            ? CafeTable::STATUS_OCCUPIED
            : CafeTable::STATUS_AVAILABLE;

        $table->update(['status' => $newStatus]);

        $availableCount = CafeTable::available()->count();
        $occupiedCount = CafeTable::occupied()->count();
        $totalTables = CafeTable::count();
        $statusLabel = $newStatus === CafeTable::STATUS_AVAILABLE ? 'Tersedia' : 'Terisi';
        $message = "Meja {$table->table_number} ditandai {$statusLabel}.";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'table' => [
                    'table_number' => $table->table_number,
                    'status' => $table->status,
                ],
                'available_count' => $availableCount,
                'occupied_count' => $occupiedCount,
                'total' => $totalTables,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Kosongkan semua meja menjadi status available.
     */
    public function reset(Request $request)
    {
        $updated = CafeTable::query()->update(['status' => CafeTable::STATUS_AVAILABLE]);
        $tables = CafeTable::orderBy('table_number')->get(['id', 'table_number', 'status', 'updated_at']);
        $totalTables = $tables->count();
        $message = $totalTables > 0
            ? 'Semua meja berhasil dikosongkan dan berstatus Tersedia.'
            : 'Belum ada data meja di database.';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => $totalTables > 0,
                'message' => $message,
                'updated_rows' => $updated,
                'tables' => $tables,
                'available_count' => $tables->where('status', CafeTable::STATUS_AVAILABLE)->count(),
                'occupied_count' => 0,
                'total' => $totalTables,
            ], $totalTables > 0 ? 200 : 404);
        }

        return back()->with($totalTables > 0 ? 'success' : 'error', $message);
    }
}
