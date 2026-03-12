<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create("questionnaire_survey_form", function (
            Blueprint $table
        ) {
            $table
                ->foreignId("survey_form_id")
                ->constrained("survey_forms")
                ->onDelete("cascade");
            $table
                ->foreignId("questionnaire_id")
                ->constrained("questionnaires")
                ->onDelete("cascade");
            $table->primary(["survey_form_id", "questionnaire_id"]);
        });
    }

    public function down()
    {
        Schema::dropIfExists("questionnaire_survey_form");
    }
};
