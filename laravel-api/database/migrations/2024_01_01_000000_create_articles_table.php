<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('content');
            $table->string('url')->nullable();
            $table->timestamp('published_date')->nullable();
            $table->boolean('is_updated')->default(false);
            $table->unsignedBigInteger('original_article_id')->nullable();
            $table->json('references')->nullable();
            $table->timestamps();

            $table->foreign('original_article_id')->references('id')->on('articles');
        });
    }

    public function down()
    {
        Schema::dropIfExists('articles');
    }
};