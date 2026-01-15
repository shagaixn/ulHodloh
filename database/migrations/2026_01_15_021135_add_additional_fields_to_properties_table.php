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
        Schema::table('properties', function (Blueprint $table) {
            $table->string('listing_type')->nullable()->after('status');
            $table->string('garage')->nullable()->after('listing_type');
            $table->string('terrace')->nullable()->after('garage');
            $table->unsignedInteger('windows')->nullable()->after('terrace');
            $table->string('floor_type')->nullable()->after('windows');
            $table->string('roof_type')->nullable()->after('floor_type');
            $table->unsignedInteger('building_floor')->nullable()->after('roof_type');
            $table->unsignedInteger('total_floors')->nullable()->after('building_floor');
            $table->string('usage_type')->nullable()->after('total_floors');
            $table->string('building_material')->nullable()->after('usage_type');
            $table->string('building_age')->nullable()->after('building_material');
            $table->string('inspection_center')->nullable()->after('building_age');
            $table->boolean('has_house')->default(false)->after('inspection_center');
            $table->string('main_image')->nullable()->after('thumbnail');
            $table->string('floor_plan')->nullable()->after('main_image');
            $table->string('youtube_url')->nullable()->after('description');
            $table->string('tiktok_url')->nullable()->after('youtube_url');
            $table->string('video_url')->nullable()->after('tiktok_url');
            $table->string('virtual_tour_url')->nullable()->after('video_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'listing_type', 'garage', 'terrace', 'windows', 'floor_type',
                'roof_type', 'building_floor', 'total_floors', 'usage_type',
                'building_material', 'building_age', 'inspection_center',
                'has_house', 'main_image', 'floor_plan', 'youtube_url',
                'tiktok_url', 'video_url', 'virtual_tour_url'
            ]);
        });
    }
};
