<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('article')) return;

        if (!Schema::hasColumn('article', 'article_type')) {
            Schema::table('article', function (Blueprint $table) {
                $table->string('article_type', 500)->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable();
            });
        }

        // The legacy article table may use a narrower charset than the Laravel
        // connection. Explicitly widen this column too, including on retry
        // after an earlier backfill failed.
        DB::statement('ALTER TABLE `article` MODIFY `article_type` VARCHAR(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL');

        DB::table('article')->whereNull('article_type')
            ->whereNotNull('designation')->update(['article_type' => DB::raw('designation')]);
    }

    public function down(): void
    {
        if (Schema::hasTable('article') && Schema::hasColumn('article', 'article_type')) {
            Schema::table('article', function (Blueprint $table) {
                $table->dropColumn('article_type');
            });
        }
    }
};
