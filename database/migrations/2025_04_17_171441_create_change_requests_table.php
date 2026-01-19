<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChangeRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('change_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('email', 255);
            $table->string('position', 180);
            $table->string('department', 180);
            $table->string('ext', 10)->nullable();
            $table->text('comment')->nullable();
            $table->string('status', 180); // Pending, Approved, Denied
            $table->string('token', 60)->unique();
            $table->string('reviewer_name', 255);
            $table->string('reviewer_email', 255);
            $table->string('reviewer_comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('change_requests');
    }
}
