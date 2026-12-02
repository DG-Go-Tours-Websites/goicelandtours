<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', fn (Blueprint $table) => $table->json('extra_sections')->nullable()); // [{title, items}] e.g. Overnights
        Schema::table('testimonials', fn (Blueprint $table) => $table->string('photo')->nullable());    // path under public/
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $table) => $table->dropColumn('extra_sections'));
        Schema::table('testimonials', fn (Blueprint $table) => $table->dropColumn('photo'));
    }
};
