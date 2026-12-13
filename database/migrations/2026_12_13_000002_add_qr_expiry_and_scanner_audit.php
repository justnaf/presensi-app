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
        Schema::table('event_static_qrs', function (Blueprint $table) {
            // Null means the QR code never expires (legacy behaviour).
            $table->timestamp('expires_at')->nullable()->after('code');
        });

        Schema::table('event_attendance', function (Blueprint $table) {
            // Operator that scanned the ticket. Null for self check-in.
            $table->foreignId('scanned_by')
                ->nullable()
                ->after('attendee_id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_attendance', function (Blueprint $table) {
            $table->dropConstrainedForeignId('scanned_by');
        });

        Schema::table('event_static_qrs', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }
};
