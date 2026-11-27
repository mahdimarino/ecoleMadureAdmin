<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiscussionPostsTable extends Migration
{
    public function up()
    {
        Schema::create('discussion_posts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedInteger('user_id');

            $table->string('title')->nullable();
            $table->text('content');

            $table->boolean('is_announcement')->default(false);

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->index('is_announcement');
        });
    }

    public function down()
    {
        Schema::dropIfExists('discussion_posts');
    }
}
