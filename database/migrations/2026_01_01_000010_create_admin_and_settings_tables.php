<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Admin accounts are kept separate from the default `users` table.
        Schema::create('admin_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Key/value site settings (brand, contact, GTM, reCAPTCHA, SEO defaults).
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        // Uploaded images (originals + generated WebP sizes).
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('path');            // e.g. media/2026/01/abc.webp
            $table->string('alt')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->json('variants')->nullable(); // {"480": "path", "960": "path"}
            $table->string('credit')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('admin_users');
    }
};
