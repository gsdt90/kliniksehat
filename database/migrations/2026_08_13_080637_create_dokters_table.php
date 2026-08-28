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
        Schema::create('dokters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()
                ->constrained(
                    table: 'users',
                    indexName: 'users_user_id'
                )
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreignId('poli_id')->constrained(
                table: 'polis',
                indexName: 'polis_poli_id'
            );
            $table->string('str_number')->unique();
            // $table->string('status_praktik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};
