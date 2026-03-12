<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create("reports", function (Blueprint $table) {
            $table->id();
            $table
                ->foreignId("record_id")
                ->constrained("records")
                ->onDelete("cascade");
            $table->unsignedInteger("total_responses");
            $table->unsignedInteger("total_employees");
            $table->decimal("percentage", 5, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists("reports");
    }
};
