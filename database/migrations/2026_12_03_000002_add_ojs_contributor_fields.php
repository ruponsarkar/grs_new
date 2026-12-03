<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddOjsContributorFields extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('article_authors')) return;

        Schema::table('article_authors', function (Blueprint $table) {
            if (!Schema::hasColumn('article_authors', 'given_name')) $table->string('given_name', 255)->nullable();
            if (!Schema::hasColumn('article_authors', 'family_name')) $table->string('family_name', 255)->nullable();
            if (!Schema::hasColumn('article_authors', 'email')) $table->string('email', 255)->nullable();
            if (!Schema::hasColumn('article_authors', 'country')) $table->string('country', 100)->nullable();
            if (!Schema::hasColumn('article_authors', 'primary_contact')) $table->boolean('primary_contact')->default(false);
            if (!Schema::hasColumn('article_authors', 'seq')) $table->unsignedInteger('seq')->default(0);
        });

        if (Schema::hasColumn('article_authors', 'is_corresponding')) {
            DB::table('article_authors')->update(['primary_contact' => DB::raw('is_corresponding')]);
        }
        if (Schema::hasColumn('article_authors', 'sort_order')) {
            DB::table('article_authors')->update(['seq' => DB::raw('sort_order')]);
        }
    }

    public function down()
    {
        if (!Schema::hasTable('article_authors')) return;
        Schema::table('article_authors', function (Blueprint $table) {
            foreach (['given_name', 'family_name', 'email', 'country', 'primary_contact', 'seq'] as $column) {
                if (Schema::hasColumn('article_authors', $column)) $table->dropColumn($column);
            }
        });
    }
}
