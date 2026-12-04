<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    /**
     * Seed 50 meja kedai (nomor 1 sampai 50) dengan status awal available.
     */
    public function run(): void
    {
        for ($number = 1; $number <= 50; $number++) {
            CafeTable::firstOrCreate(
                ['table_number' => $number],
                ['status' => CafeTable::STATUS_AVAILABLE]
            );
        }
    }
}
