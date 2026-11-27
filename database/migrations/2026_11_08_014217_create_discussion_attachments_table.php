<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiscussionAttachmentsTable extends Migration
{
    public function up()
    {
        Schema::create('discussion_attachments', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('post_id')->nullable();
            $table->unsignedBigInteger('reply_id')->nullable();
            $table->unsignedBigInteger('user_id');

            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);

            $table->timestamps();

            $table->foreign('post_id')
                ->references('id')
                ->on('discussion_posts')
                ->onDelete('cascade');

            $table->foreign('reply_id')
                ->references('id')
                ->on('discussion_replies')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('discussion_attachments');
    }
}
