<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();

            // Contact details
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->index();
            $table->string('country_code', 8);                  // e.g. +1
            $table->string('phone_e164', 20);                   // e.g. +14155550123
            $table->string('preferred_date')->nullable();
            $table->string('second_quote')->nullable();
            $table->text('special_request')->nullable();

            // Context
            $table->string('form_name');                        // hero_quiz | header_modal | package_quote | ask_question | contact
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('package_name')->nullable();
            $table->json('quiz_answers')->nullable();

            // Consent and compliance evidence (stored exactly as shown at submit time)
            $table->boolean('consent_given');
            $table->text('consent_text');
            $table->string('terms_version', 40);
            $table->timestamp('consent_at');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('page_url')->nullable();

            // Tracking: first touch (captured on first visit) and last touch (this submission)
            $table->json('tracking_first')->nullable();
            $table->json('tracking_last')->nullable();

            // Workflow
            $table->string('status')->default('new')->index();  // new|contacted|quoted|won|lost
            $table->text('notes')->nullable();

            // GoHighLevel sync
            $table->string('ghl_status')->default('off');       // off|pending|synced|failed
            $table->string('ghl_contact_id')->nullable();
            $table->text('ghl_error')->nullable();
            $table->timestamp('ghl_synced_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
