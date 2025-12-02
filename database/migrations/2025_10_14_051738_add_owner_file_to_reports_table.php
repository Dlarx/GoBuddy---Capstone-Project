<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('admin_file_path')->nullable()->after('title');
            $table->string('owner_file_path')->nullable()->after('admin_file_path');
            $table->dropColumn('file_path');
        });
    }
    
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('file_path')->nullable();
            $table->dropColumn(['admin_file_path', 'owner_file_path']);
        });
    }
    
};
