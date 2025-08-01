<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cdw1_post', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content');
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->unsignedBigInteger('topic_id');
            $table->string('type')->default('post');
            $table->integer('status')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('topic_id')->references('id')->on('cdw1_topic')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('cdw1_user')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('cdw1_user')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cdw1_post');
    }
};
