<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cdw1_config', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('phone');
            $table->string('email');
            $table->string('address');
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->text('meta_desc')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cdw1_config');
    }
};
