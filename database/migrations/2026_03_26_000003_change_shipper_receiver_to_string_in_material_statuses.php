<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_statuses', function (Blueprint $table) {
            $table->dropForeign(['shipper']);
            $table->dropForeign(['receiver']);
        });

        Schema::table('material_statuses', function (Blueprint $table) {
            $table->string('shipper')->nullable()->change();
            $table->string('receiver')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Not reversible cleanly
    }
};
