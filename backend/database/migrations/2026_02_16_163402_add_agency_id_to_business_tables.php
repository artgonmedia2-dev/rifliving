<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->foreignId('agency_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->index('agency_id');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('agency_id')->nullable()->after('client_id')->constrained()->nullOnDelete();
            $table->index('agency_id');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('agency_id')->nullable()->after('receiver_id')->constrained()->nullOnDelete();
            $table->index('agency_id');
        });

        Schema::table('lead_intelligence', function (Blueprint $table) {
            $table->foreignId('agency_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->index('agency_id');
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
        });
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
        });
        Schema::table('lead_intelligence', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
        });
    }
};
