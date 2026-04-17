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
        Schema::create('grant_forms', function (Blueprint $table) {
            $table->id();

            $table->string('fio');
            $table->string('phone');
            $table->string('email');

            $table->string('faculty');
            $table->string('direction');
            $table->string('course');
            $table->string('group');

            $table->decimal('gpa', 3, 2);
            $table->integer('absences');
            $table->string('lang');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('reg_status')->default('Jarayonda');
            $table->string('admin_status')->default('Jarayonda');
            $table->string('final_status')->default('Jarayonda');
            $table->decimal('grant_score', 5, 2)->default(0);
            $table->string('language_certificate')->nullable();
            $table->string('activity_file')->nullable();
            $table->string('grant_type')->nullable();
            $table->integer('min_score')->nullable();
            $table->integer('max_score')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grant_forms');
    }
};
