<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArticleAuthorsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('article_authors')) return;

        Schema::create('article_authors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('article_id');
            $table->string('author_name', 255);
            $table->string('given_name', 255)->nullable();
            $table->string('family_name', 255)->nullable();
            $table->text('affiliation')->nullable();
            $table->string('email', 255)->nullable();
            $table->string('country', 100)->nullable();
            $table->boolean('is_corresponding')->default(false);
            $table->boolean('primary_contact')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedInteger('seq')->default(0);
            $table->timestamps();
            $table->foreign('article_id')->references('id')->on('article')->onDelete('cascade');
            $table->index(['article_id', 'sort_order']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('article_authors');
    }
}
