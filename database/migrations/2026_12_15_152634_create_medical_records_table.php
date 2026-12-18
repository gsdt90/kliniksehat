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
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('record_number', 20)->unique();
            $table->foreignId('patient_id')->constrained(
                table: 'patients',
                indexName: 'medical_record_patient_id'
            )->cascadeOnDelete();
            $table->foreignId('dokter_id')->constrained(
                table: 'dokters',
                indexName: 'medical_record_dokter_id'
            )->cascadeOnDelete();
            $table->foreignId('registration_id')->constrained(
                table: 'registrations',
                indexName: 'medical_record_registration_id'
            )->cascadeOnDelete();
            $table->string('diagnose');
            $table->string('prescription');
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
