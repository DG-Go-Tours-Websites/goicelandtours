<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** "10,000+Travelers" was missing its space. */
    public function up(): void
    {
        foreach (Page::all() as $page) {
            $sections = json_encode($page->sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($sections && str_contains($sections, '10,000+Travelers')) {
                $page->sections = json_decode(str_replace('10,000+Travelers', '10,000+ Travelers', $sections), true);
                $page->save();
            }
        }
    }

    public function down(): void {}
};
