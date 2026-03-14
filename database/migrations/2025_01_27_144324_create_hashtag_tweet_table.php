<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('hashtag_tweet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hashtag_id')->constrained()->onDelete('cascade'); // Foreign key to hashtags table
            $table->foreignId('tweet_id')->constrained()->onDelete('cascade'); // Foreign key to tweets table
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('hashtag_tweet');
    }
    
};
