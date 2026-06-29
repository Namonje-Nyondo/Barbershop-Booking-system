<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to alter the column without requiring doctrine/dbal
        DB::statement("ALTER TABLE `bookings` MODIFY `customer_email` VARCHAR(255) NULL;");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `bookings` MODIFY `customer_email` VARCHAR(255) NOT NULL;");
    }
};
