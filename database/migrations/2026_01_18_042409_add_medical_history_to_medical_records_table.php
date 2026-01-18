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
        Schema::table('medical_records', function (Blueprint $table) {
            $table->string('blood_pressure')->after('doctor_id')->nullable();
            $table->string('weight')->after('blood_pressure')->nullable();
            $table->string('height')->after('weight')->nullable();
            $table->boolean('heart_disease')->after('height')->default(false);
            $table->boolean('diabetes')->after('heart_disease')->default(false);
            $table->boolean('haemophilia')->after('diabetes')->default(false);
            $table->boolean('hepatitis')->after('haemophilia')->default(false);
            $table->boolean('gastritis')->after('hepatitis')->default(false);
            $table->text('other_diseases')->after('gastritis')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropColumn([
                'blood_pressure', 'weight', 'height', 'heart_disease', 
                'diabetes', 'haemophilia', 'hepatitis', 'gastritis', 
                'other_diseases'
            ]);
        });
    }
};
