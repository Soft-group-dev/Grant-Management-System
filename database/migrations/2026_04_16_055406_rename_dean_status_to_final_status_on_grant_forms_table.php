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
        if (Schema::hasColumn('grant_forms', 'dean_status') && ! Schema::hasColumn('grant_forms', 'final_status')) {
            Schema::table('grant_forms', function (Blueprint $table) {
                $table->renameColumn('dean_status', 'final_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('grant_forms', 'final_status') && ! Schema::hasColumn('grant_forms', 'dean_status')) {
            Schema::table('grant_forms', function (Blueprint $table) {
                $table->renameColumn('final_status', 'dean_status');
            });
        }
    }
};
