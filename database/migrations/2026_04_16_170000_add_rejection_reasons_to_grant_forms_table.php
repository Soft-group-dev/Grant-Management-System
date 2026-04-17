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
            $table->text('reg_rejection_reason')->nullable()->after('reg_reviewed_by');
            $table->text('admin_rejection_reason')->nullable()->after('admin_reviewed_by');
            $table->text('final_rejection_reason')->nullable()->after('final_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grant_forms', function (Blueprint $table) {
            $table->dropColumn([
                'reg_rejection_reason',
                'admin_rejection_reason',
                'final_rejection_reason',
            ]);
        });
    }
};
