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
        Schema::table('ems_registrations', function (Blueprint $table) {
            $table->renameColumn('ktp_photo', 'ktp_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ems_registrations', function (Blueprint $table) {
            $table->renameColumn('ktp_image', 'ktp_photo');
        });
    }
};
