
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrivateCoursePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('private_course_payments', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('private_course_id');
            $table->decimal('amount', 10, 2);

            $table->date('paid_at');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();

            $table->unsignedInteger('recorded_by');

            $table->timestamps();

            $table->foreign('private_course_id')
                ->references('id')->on('private_courses')
                ->onDelete('cascade');

            $table->foreign('recorded_by')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->index(['private_course_id', 'paid_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('private_course_payments');
    }
}
