<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('event_attendance', function (Blueprint $table) {
            $table->decimal('distance_meters', 10, 2)->nullable()->after('latitude');
        });

        // Remove legacy duplicates before enforcing the uniqueness rules.
        // Keep the earliest row for each logical attendance.
        DB::statement(
            'DELETE FROM event_attendance
             WHERE attendee_id IS NOT NULL
               AND id NOT IN (
                   SELECT keep_id FROM (
                       SELECT MIN(id) AS keep_id
                       FROM event_attendance
                       WHERE attendee_id IS NOT NULL
                       GROUP BY event_id, attendee_id
                   ) AS keep
               )'
        );

        DB::statement(
            'DELETE FROM event_attendance
             WHERE user_id IS NOT NULL
               AND id NOT IN (
                   SELECT keep_id FROM (
                       SELECT MIN(id) AS keep_id
                       FROM event_attendance
                       WHERE user_id IS NOT NULL
                       GROUP BY event_id, user_id
                   ) AS keep
               )'
        );

        DB::statement(
            'DELETE FROM event_attendees
             WHERE id NOT IN (
                 SELECT keep_id FROM (
                     SELECT MIN(id) AS keep_id
                     FROM event_attendees
                     GROUP BY event_id, user_id
                 ) AS keep
             )'
        );

        Schema::table('event_attendance', function (Blueprint $table) {
            // A ticket (attendee) may only be checked in once per event.
            $table->unique(['event_id', 'attendee_id']);
            // A signed-in user may only be recorded once per event.
            $table->unique(['event_id', 'user_id']);
        });

        Schema::table('event_attendees', function (Blueprint $table) {
            // A user may only register once per event.
            $table->unique(['event_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_attendees', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'user_id']);
        });

        Schema::table('event_attendance', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'attendee_id']);
            $table->dropUnique(['event_id', 'user_id']);
            $table->dropColumn('distance_meters');
        });
    }
};
