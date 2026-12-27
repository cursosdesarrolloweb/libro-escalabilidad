<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->unique('booking_id');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (! Schema::hasIndex('tickets', 'tickets_booking_id_index')) {
                $table->index('booking_id');
            }

            $table->dropUnique(['booking_id']);
        });
    }
};
