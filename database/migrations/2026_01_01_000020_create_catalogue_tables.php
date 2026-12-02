<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();        // matches reference URLs: self-drive, private-escorted, coach-tours
            $table->string('tagline')->nullable();
            $table->text('summary')->nullable();
            $table->string('image')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->unsignedInteger('review_count')->nullable(); // reference shows e.g. "24 reviews"; [CONFIRM]
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('nights')->nullable();
            $table->decimal('price_from', 10, 2)->nullable();
            $table->decimal('price_was', 10, 2)->nullable();   // struck-through price shown on the reference cards
            $table->string('currency', 3)->default('USD');
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();        // sanitised rich text
            $table->json('highlights')->nullable();
            $table->json('itinerary')->nullable();              // [{day, title, body}]
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('faqs')->nullable();                   // [{question, answer}]
            $table->string('seo_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('social_image')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('noindex')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_published', 'is_featured']);
        });

        Schema::create('package_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('alt');                              // alt text is mandatory
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_images');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('destinations');
        Schema::dropIfExists('tour_types');
    }
};
