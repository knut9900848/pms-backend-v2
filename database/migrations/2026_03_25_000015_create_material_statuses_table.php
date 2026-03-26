<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_statuses', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('step')->default(0);
            $table->date('estimated_delivery_date')->nullable();
            $table->string('ship_address')->nullable();
            $table->foreignId('shipper')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('receiver')->nullable()->constrained('users')->nullOnDelete();
            $table->string('related_document')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_statuses');
    }
};
