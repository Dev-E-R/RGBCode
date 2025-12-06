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
        Schema::table('files', function (Blueprint $table) {
            // Change extension from ENUM to VARCHAR to allow any extension
            $table->string('extension', 20)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            // Revert back to original ENUM
            $table->enum('extension', ['txt', 'cpp', 'ipynb', 'html', 'js'])->change();
        });
    }
};
