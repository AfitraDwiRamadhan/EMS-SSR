<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recruitments', function (Blueprint $table) {

            $table->id();

            $table->string('full_name');

            $table->integer('age');

            $table->string('discord');

            $table->text('vision_mission')->nullable();

            $table->text('roleplay_experience')->nullable();

            $table->string('ktp_image')->nullable();

            $table->text('reason');

            $table->enum('status', [

                'pending',
                'accepted',
                'rejected',

            ])->default('pending');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruitments');
    }
};