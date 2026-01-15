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
       Schema::create('properties', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->decimal('price', 15, 2);
    $table->string('address');
    $table->string('city');
    $table->string('country')->nullable();
    $table->unsignedSmallInteger('beds');
    $table->unsignedSmallInteger('baths');
    $table->unsignedInteger('area');
    $table->string('property_type', 50);
    $table->enum('status', ['for_sale', 'for_rent', 'sold', 'rented']);
    $table->string('thumbnail')->nullable();
    $table->longText('description')->nullable();
    $table->boolean('featured')->default(false);
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->timestamps();

    $table->index(['slug', 'city', 'status', 'featured']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
