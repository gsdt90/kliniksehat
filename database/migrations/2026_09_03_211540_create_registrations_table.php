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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('patient_id')->constrained(
                table: 'patients',
                indexName: 'patients_patient_id'
            )->onUpdate('cascade');
            $table->foreignId('dokter_id')->constrained(
                table: 'dokters',
                indexName: 'dokters_dokter1_id'
            )->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreignId('poli_id')->constrained(
                table: 'polis',
                indexName: 'polis_poli1_id'
            );
            $table->foreignId('created_by')->constrained(
                table: 'users',
                indexName: 'users_create_by'
            )->onUpdate('cascade')
                ->onDelete('cascade');
            $table->unsignedInteger('queue_number');
            $table->date('registration_date');
            $table->time('registration_time');
            $table->string('complaint');
            $table->string('status')->default('belum_checkin');
            $table->timestamp('checkin_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
