<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ems_registrations', function (Blueprint $table) {

            $table->id();

            $table->string('full_name');

            $table->integer('age');

            $table->string('discord');

            $table->string('ktp_photo');

            $table->longText('vision_mission');

            $table->longText('roleplay_experience');

            $table->longText('join_reason');

            $table->enum('status', [
                'Pending',
                'Accepted',
                'Rejected'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ems_registrations');
    }
};