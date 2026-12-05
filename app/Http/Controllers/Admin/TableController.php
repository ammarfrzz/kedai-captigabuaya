<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Tampilkan halaman Kelola Meja.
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
     * Tambah meja baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => ['required', 'integer', 'min:1', 'max:999', 'unique:cafe_tables,table_number'],
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.integer'  => 'Nomor meja harus berupa angka bulat.',
            'table_number.min'      => 'Nomor meja minimal adalah 1.',
            'table_number.max'      => 'Nomor meja maksimal adalah 999.',
            'table_number.unique'   => 'Nomor meja tersebut sudah terdaftar.',
        ]);

        $table = CafeTable::create([
            'table_number' => (int) $validated['table_number'],
            'status'       => CafeTable::STATUS_AVAILABLE,
        ]);

        $tables = CafeTable::orderBy('table_number')->get(['id', 'table_number', 'status', 'updated_at']);
        $message = "Meja {$table->table_number} berhasil ditambahkan.";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'         => true,
                'message'         => $message,
                'table'           => [
                    'table_number' => $table->table_number,
                    'status'       => $table->status,
                ],
                'tables'          => $tables,
                'available_count' => $tables->where('status', CafeTable::STATUS_AVAILABLE)->count(),
                'occupied_count'  => $tables->where('status', CafeTable::STATUS_OCCUPIED)->count(),
                'total'           => $tables->count(),
            ], 201);
        }

        return back()->with('success', $message);
    }

    /**
     * Hapus meja dari database (hanya jika tidak sedang terisi).
     */
    public function destroy(Request $request, int $tableNumber)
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

        if (!$table->isAvailable()) {
            $occupiedMsg = "Meja {$tableNumber} sedang terisi. Kosongkan meja terlebih dahulu sebelum menghapus.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $occupiedMsg,
                ], 422);
            }

            return back()->with('error', $occupiedMsg);
        }

        $table->delete();

        $tables = CafeTable::orderBy('table_number')->get(['id', 'table_number', 'status', 'updated_at']);
        $message = "Meja {$tableNumber} berhasil dihapus.";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'         => true,
                'message'         => $message,
                'tables'          => $tables,
                'available_count' => $tables->where('status', CafeTable::STATUS_AVAILABLE)->count(),
                'occupied_count'  => $tables->where('status', CafeTable::STATUS_OCCUPIED)->count(),
                'total'           => $tables->count(),
            ]);
        }

        return back()->with('success', $message);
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
