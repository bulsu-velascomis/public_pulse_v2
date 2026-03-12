<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create("survey_forms", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("description");
            $table->dateTime("date_start");
            $table->dateTime("date_end");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists("survey_forms");
    }
};
