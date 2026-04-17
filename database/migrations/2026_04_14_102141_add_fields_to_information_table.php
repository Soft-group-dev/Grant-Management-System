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
        Schema::table('information', function (Blueprint $table) {
            $table->date('application_start_date')->nullable()->after('id');
            $table->date('application_end_date')->nullable()->after('application_start_date');
            $table->decimal('allocated_amount', 15, 2)->nullable()->after('application_end_date');
            $table->text('faculty_information')->nullable()->after('allocated_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('information', function (Blueprint $table) {
            $table->dropColumn([
                'application_start_date',
                'application_end_date',
                'allocated_amount',
                'faculty_information',
            ]);
        });
    }
};
