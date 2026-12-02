<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_types', function (Blueprint $table) {
            // Structured copy for the category landing page (hero lines, intro, bullets...). Loaded by import:wordpress.
            $table->json('content')->nullable()->after('summary');
        });
    }

    public function down(): void
    {
        Schema::table('tour_types', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }
};
