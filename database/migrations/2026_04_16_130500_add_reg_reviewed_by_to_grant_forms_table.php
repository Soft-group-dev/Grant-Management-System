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
        Schema::table('grant_forms', function (Blueprint $table) {
            $table->foreignId('reg_reviewed_by')
                ->nullable()
                ->after('reg_status')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grant_forms', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reg_reviewed_by');
        });
    }
};
