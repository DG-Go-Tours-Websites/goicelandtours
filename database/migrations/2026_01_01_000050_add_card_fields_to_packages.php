<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            // Social-proof figures shown on package cards, copied from the reference site.
            // [CONFIRM] each is genuine before launch: leave empty to hide the badge.
            $table->unsignedInteger('review_count')->nullable()->after('currency');
            $table->unsignedInteger('booked_this_month')->nullable()->after('review_count');
            $table->unsignedInteger('hours_left')->nullable()->after('booked_this_month');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['review_count', 'booked_this_month', 'hours_left']);
        });
    }
};
