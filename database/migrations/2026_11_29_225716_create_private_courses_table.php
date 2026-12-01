
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrivateCoursesTable extends Migration
{
    public function up()
    {
        Schema::create('private_courses', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('student_id');
            $table->unsignedInteger('teacher_id');

            $table->string('subject');
            $table->text('description')->nullable();

            // fixed = one total price, hourly = rate per hour
            $table->enum('pricing_type', ['fixed', 'hourly']);

            $table->decimal('total_price', 10, 2)->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->enum('status', [
                'active',
                'completed',
                'cancelled'
            ])->default('active');

            $table->text('remarks')->nullable();

            $table->unsignedInteger('created_by');

            $table->timestamps();

            $table->foreign('student_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->foreign('teacher_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->foreign('created_by')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->index(['student_id', 'status']);
            $table->index(['teacher_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('private_courses');
    }
}
