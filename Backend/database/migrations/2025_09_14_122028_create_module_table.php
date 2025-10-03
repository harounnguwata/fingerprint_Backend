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
        Schema::create('modules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('color', 7); // Hex color code
            $table->timestamps();
        });
        // Add module_id to courses timetable if it doesn't exist
              if (!Schema::hasColumn('timetable', 'module_id')) {
            Schema::table('timetable', function (Blueprint $table) {
                $table->uuid('module_id')->nullable();
                $table->foreign('module_id')
                    ->references('id')
                    ->on('module')
                    ->onDelete('set null');
            });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
