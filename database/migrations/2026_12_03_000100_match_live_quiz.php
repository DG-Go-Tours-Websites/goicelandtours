<?php

use App\Models\QuizStep;
use App\Support\LiveQuiz;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Brings an existing quiz in line with the reference site. A fresh database gets it from the seeder instead. */
    public function up(): void
    {
        if (QuizStep::exists()) {
            DB::transaction(fn () => LiveQuiz::install());
        }
    }

    public function down(): void
    {
        // The earlier demo questions are not restored.
    }
};
