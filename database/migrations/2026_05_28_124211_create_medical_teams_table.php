<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_teams', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->enum('role', [
                'EMS Management',
                'Dokter Spesialis',
                'Dokter Umum',
                'Paramedic',
                'EMT',
                'Trainee',
                'Alumni',
                'Apoteker'
            ]);

            $table->text('description')->nullable();

            $table->string('photo')->nullable();

            $table->string('discord')->nullable();

            $table->string('password')->nullable();

            $table->boolean('is_active')->default(true);

            $table->integer('hierarchy_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_teams');
    }
};