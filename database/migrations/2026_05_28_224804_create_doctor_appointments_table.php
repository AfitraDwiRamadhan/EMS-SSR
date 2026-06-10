<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_appointments', function (Blueprint $table) {

            $table->id();

            $table->string('patient_name');

            $table->string('phone_number');

            $table->string('doctor_type');

            $table->string('specialization');

            $table->date('appointment_date');

            $table->string('ktp_photo');

            $table->longText('complaint');

            $table->string('discord');

            $table->enum('status', [
                'Pending',
                'Approved',
                'Completed',
                'Rejected'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_appointments');
    }
};