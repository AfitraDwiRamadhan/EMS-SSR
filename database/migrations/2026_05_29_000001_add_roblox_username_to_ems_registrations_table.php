<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ems_registrations', function (Blueprint $table) {
            $table->string('roblox_username')->nullable()->after('discord');
        });
    }

    public function down(): void
    {
        Schema::table('ems_registrations', function (Blueprint $table) {
            $table->dropColumn('roblox_username');
        });
    }
};
