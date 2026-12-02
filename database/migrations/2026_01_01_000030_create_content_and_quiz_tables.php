<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Editable pages: home sections, about, contact, terms, privacy, etc.
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('h1')->nullable();
            $table->longText('body')->nullable();               // sanitised rich text
            $table->json('sections')->nullable();              // structured section text (home page)
            $table->string('seo_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('social_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->string('terms_version')->nullable();        // used on terms/privacy pages
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->nullable();
            $table->text('quote');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('is_placeholder')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->string('group')->default('home');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('quiz_steps', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();                    // e.g. time_of_year, group_size
            $table->string('question');
            $table->string('type')->default('tiles');           // tiles | select
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('quiz_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_step_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value');
            $table->string('icon')->nullable();                 // icon name or emoji
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_options');
        Schema::dropIfExists('quiz_steps');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('pages');
    }
};
