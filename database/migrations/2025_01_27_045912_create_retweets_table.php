<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('retweets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('tweet_id')->constrained()->onDelete('cascade');
            $table->text('comment')->nullable(); // Optional quote tweet content
            $table->timestamps();
            // Prevent duplicate retweets
            $table->unique(['user_id', 'tweet_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('retweets');
    }
};
?>