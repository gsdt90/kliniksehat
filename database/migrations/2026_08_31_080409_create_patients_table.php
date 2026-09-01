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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->unique()
                ->constrained(
                    table: 'users',
                    indexName: 'users_created_by'
                );
            $table->string('nik')->unique();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->date('birth_date');
            $table->string('gender');
            $table->string('address');
            $table->string('phone');
            $table->string('blood_type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
