<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiscussionRepliesTable extends Migration
{
    public function up()
    {
        Schema::create('discussion_replies', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('post_id');
            $table->unsignedInteger('user_id');

            $table->text('content');

            $table->timestamps();

            $table->foreign('post_id')
                ->references('id')
                ->on('discussion_posts')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->index('post_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('discussion_replies');
    }
}
