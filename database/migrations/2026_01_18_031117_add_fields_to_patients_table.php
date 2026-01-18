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
        Schema::table('patients', function (Blueprint $table) {
            $table->string('nik')->nullable()->unique()->after('name');
            $table->string('place_of_birth')->nullable()->after('date_of_birth');
            $table->string('occupation')->nullable()->after('gender');
            $table->text('office_address')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['nik', 'place_of_birth', 'occupation', 'office_address']);
        });
    }
};
