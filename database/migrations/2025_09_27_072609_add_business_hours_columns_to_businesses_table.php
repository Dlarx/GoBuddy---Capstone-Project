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
        Schema::table('businesses', function (Blueprint $table) {
            foreach (['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day) {
                $table->boolean("{$day}_enabled")->default(false);
                $table->time("{$day}_open")->nullable();
                $table->time("{$day}_close")->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            foreach (['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day) {
                $table->dropColumn([
                    "{$day}_enabled",
                    "{$day}_open",
                    "{$day}_close",
                ]);
            }
        });
    }
};
