<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('bulletin_event');
        Schema::dropIfExists('bulletin_news');
        Schema::dropIfExists('bevents');
        Schema::dropIfExists('bnews');
        Schema::dropIfExists('bulletins');
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->string('period');
            $table->string('edito_title', 255);
            $table->text('edito_text');
            $table->longText('huma');
            $table->json('rules');
            $table->timestamps();
        });

        Schema::create('bulletin_event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulletin_id')
                ->references('id')
                ->on('bulletins')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('event_id')
                ->references('id')
                ->on('events')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });


        Schema::create('bulletin_news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bulletin_id')
                ->references('id')
                ->on('bulletins')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreignId('news_id')
                ->references('id')
                ->on('news')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        Schema::create('bevents', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id', false, true);
            $table->integer('bull_id', false, true);
            $table->longText('info');
            $table->timestamps();
        });

        Schema::create('bnews', function (Blueprint $table) {
            $table->id();
            $table->integer('news_id', false, true);
            $table->integer('bull_id', false, true);
            $table->longText('info');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
