<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('punch_jsas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('punch_id')->constrained()->cascadeOnDelete();
            $table->string('jsa_no')->nullable();
            $table->string('submitted_by')->nullable();
            $table->string('reviewed_by')->nullable();
            $table->string('approved_by')->nullable();
            $table->string('job_description')->nullable();
            $table->string('location')->nullable();
            $table->date('date')->nullable();
            $table->json('ppe')->nullable();
            $table->json('steps')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('punch_jsas');
    }
};
