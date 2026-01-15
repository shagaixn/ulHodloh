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
        // SQLite doesn't support modifying enums, so we need to use a different approach
        // Change property_type to string type to accept Mongolian values
        Schema::table('properties', function (Blueprint $table) {
            $table->string('property_type', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Revert to enum if needed
            $table->enum('property_type', ['apartment', 'house', 'villa', 'land', 'office'])->change();
        });
    }
};
