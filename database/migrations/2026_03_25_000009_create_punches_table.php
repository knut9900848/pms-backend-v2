<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('punches', function (Blueprint $table) {
            $table->id();
            $table->string('number');
            $table->string('ref_no')->nullable();
            $table->string('type')->nullable();
            $table->string('grade');
            $table->string('tag_no')->nullable();
            $table->string('sys_no')->nullable();
            $table->tinyInteger('priority')->default(1);
            $table->string('issued_by')->nullable();
            $table->decimal('estimated_mh', 5, 2)->nullable();
            $table->date('issued_date')->nullable();
            $table->date('target_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->text('client_comment')->nullable();
            $table->text('vendor_comment')->nullable();
            $table->text('description')->nullable();
            $table->text('working_summary')->nullable();
            $table->string('status')->default('OPEN');
            $table->tinyInteger('process')->default(1);
            $table->foreignId('client_id')->constrained();
            $table->foreignId('project_id')->constrained();
            $table->foreignId('sub_project_id')->constrained();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('process');
            $table->index('grade');
            $table->index(['client_id', 'project_id', 'sub_project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('punches');
    }
};
