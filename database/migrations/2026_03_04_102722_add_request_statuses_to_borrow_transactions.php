<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE borrow_transactions MODIFY COLUMN status ENUM('Menunggu Persetujuan', 'Dipinjam', 'Dikembalikan', 'Terlambat', 'Ditolak') DEFAULT 'Menunggu Persetujuan'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE borrow_transactions MODIFY COLUMN status ENUM('Dipinjam', 'Dikembalikan', 'Terlambat') DEFAULT 'Dipinjam'");
    }
};
