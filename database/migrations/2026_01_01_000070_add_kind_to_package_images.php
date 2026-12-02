<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('package_images', function (Blueprint $table) {
            // 'photo' images can be a card/hero cover; 'map' images (itinerary route maps) appear in the package page's Map panel.
            $table->string('kind', 10)->default('photo')->after('alt');
        });
    }

    public function down(): void
    {
        Schema::table('package_images', function (Blueprint $table) {
            $table->dropColumn('kind');
        });
    }
};
