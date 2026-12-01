
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrivateCourseSessionsTable extends Migration
{
    public function up()
    {
        Schema::create('private_course_sessions', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('private_course_id');
            $table->date('session_date');

            // Store duration as minutes: 120 = 2 hours
            $table->unsignedInteger('duration_minutes');

            $table->unsignedInteger('teacher_id');

            $table->enum('status', [
                'scheduled',
                'completed',
                'cancelled'
            ])->default('scheduled');

            $table->enum('course_type', [
                'online',
                'in_person'
            ])->default('in_person');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->foreign('private_course_id')
                ->references('id')->on('private_courses')
                ->onDelete('cascade');

            $table->foreign('teacher_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->index(['private_course_id', 'session_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('private_course_sessions');
    }
}
