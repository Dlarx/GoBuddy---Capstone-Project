<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('is_visible');
            $table->enum('approval_status', ['draft','pending','approved','rejected'])->default('draft')->after('is_approved');
            $table->unsignedBigInteger('approved_by')->nullable()->after('approval_status');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('rejection_reason')->nullable()->after('approved_at');

            // optional FK to users (admins)
            $table->foreign('approved_by')->references('id')->on('users')->cascadeOnDelete()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['is_approved','approval_status','approved_by','approved_at','rejection_reason']);
        });
    }
};

