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
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn('description');
        $table->string('customer_phone', 20)->after('customer_name');
        $table->text('notes')->nullable()->after('booking_time');
        $table->string('status')->default('Pending')->after('notes');
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['customer_phone', 'notes', 'status']);
        $table->text('description')->nullable();
    });
}
};
