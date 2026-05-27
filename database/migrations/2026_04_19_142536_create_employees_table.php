<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone');
            $table->string('emergency_phone');
            $table->text('address');
            $table->date('appointment_date');
            $table->string('national_number',20);
            $table->integer('age');
            $table->date('date_of_birth');
            $table->decimal('basic_salary', 10, 2)->default(0);
            $table->boolean('status')->default(1);


            $table->foreignId('nationality_id')->constrained('nationalities')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('specialization_id')->constrained('specializations')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('gender_id')->constrained('genders')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('job_grade_id')->constrained('job_grades')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('workplace_id')->constrained('workplaces')->cascadeOnDelete()->cascadeOnUpdate();

            $table->timestamps();

        });
    }


    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
